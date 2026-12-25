<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingRequest;
use App\Models\Booking;
use App\UserRole;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookingController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['nullable', 'in:pending,approved,rejected,cancelled'],
            'search' => ['nullable', 'string', 'max:120'],
        ]);

        $query = Booking::query()
            ->with('room')
            ->where('user_id', $request->user()->getAuthIdentifier())
            ->latest();

        if (isset($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        if (isset($validated['search'])) {
            $search = trim($validated['search']);

            if ($search !== '') {
                $query->where(function ($bookingQuery) use ($search): void {
                    $bookingQuery
                        ->where('activity_name', 'like', "%{$search}%")
                        ->orWhereHas('room', fn ($roomQuery) => $roomQuery
                            ->where('name', 'like', "%{$search}%"));
                });
            }
        }

        $bookings = $query->get();
        $allStatuses = Booking::query()
            ->where('user_id', $request->user()->getAuthIdentifier())
            ->pluck('status');

        return response()->json([
            'summary' => [
                'total' => $allStatuses->count(),
                'pending' => $allStatuses->filter(fn (string $status): bool => $status === 'pending')->count(),
                'approved' => $allStatuses->filter(fn (string $status): bool => $status === 'approved')->count(),
                'rejected' => $allStatuses->filter(fn (string $status): bool => $status === 'rejected')->count(),
                'cancelled' => $allStatuses->filter(fn (string $status): bool => $status === 'cancelled')->count(),
            ],
            'bookings' => $bookings->map(fn (Booking $booking): array => [
                'id' => $booking->id,
                'activity_name' => $booking->activity_name,
                'activity_description' => $booking->activity_description,
                'room' => [
                    'id' => $booking->room?->id,
                    'name' => $booking->room?->name,
                    'location' => $booking->room?->location,
                ],
                'start_date' => $booking->start_date,
                'end_date' => $booking->end_date,
                'start_time' => substr((string) $booking->start_time, 0, 5),
                'end_time' => substr((string) $booking->end_time, 0, 5),
                'participant_count' => $booking->participant_count,
                'status' => $booking->status,
                'rejection_note' => $booking->rejection_note,
                'submitted_at' => $booking->created_at->toIso8601String(),
                'detail_url' => route('mahasiswa.peminjaman.show', $booking),
                'status_history_url' => route('mahasiswa.peminjaman.status-history', $booking),
                'document_url' => route('mahasiswa.peminjaman.document', $booking),
            ])->values(),
        ]);
    }

    public function downloadDocument(Request $request, Booking $booking): StreamedResponse
    {
        $this->ensureCanView($request, $booking);

        $disk = Storage::disk('local');
        abort_unless($disk->exists($booking->document_path), 404);

        return $disk->download($booking->document_path, basename($booking->document_path));
    }

    public function viewDocument(Request $request, Booking $booking): StreamedResponse
    {
        $this->ensureCanView($request, $booking);

        $disk = Storage::disk('local');
        abort_unless($disk->exists($booking->document_path), 404);

        return $disk->response(
            $booking->document_path,
            basename($booking->document_path),
            ['Content-Disposition' => 'inline; filename="'.basename($booking->document_path).'"'],
        );
    }

    public function show(Request $request, Booking $booking): JsonResponse|View
    {
        $this->ensureCanView($request, $booking);

        if ($request->expectsJson()) {
            $booking->load(['room', 'user']);

            return response()->json([
                'id' => $booking->id,
                'activity_name' => $booking->activity_name,
                'activity_description' => $booking->activity_description,
                'room' => [
                    'id' => $booking->room?->id,
                    'name' => $booking->room?->name,
                    'location' => $booking->room?->location,
                    'capacity' => $booking->room?->capacity,
                ],
                'start_date' => $booking->start_date,
                'end_date' => $booking->end_date,
                'start_time' => substr((string) $booking->start_time, 0, 5),
                'end_time' => substr((string) $booking->end_time, 0, 5),
                'participant_count' => $booking->participant_count,
                'status' => $booking->status,
                'rejection_note' => $booking->rejection_note,
                'document_name' => basename($booking->document_path),
            ]);
        }

        $booking->load(['room', 'user', 'statusHistories']);

        return view('peminjaman-detail', compact('booking'));
    }

    public function statusHistory(Request $request, Booking $booking): JsonResponse
    {
        $this->ensureCanView($request, $booking);

        $histories = $booking->statusHistories()
            ->with('changedBy')
            ->get()
            ->map(fn ($history): array => [
                'id' => $history->id,
                'previous_status' => $history->prev_status,
                'new_status' => $history->new_status,
                'changed_by' => $history->changedBy?->name,
                'changed_at' => $history->created_at->toIso8601String(),
            ]);

        return response()->json([
            'booking_id' => $booking->id,
            'histories' => $histories,
        ]);
    }

    public function store(BookingRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $documentPath = $validated['document']->store('bookings', 'local');

        if ($documentPath === false) {
            return back()->withErrors(['document' => 'Dokumen gagal disimpan.'])->withInput();
        }

        unset($validated['document']);

        DB::transaction(function () use ($validated, $documentPath, $request): void {
            $booking = Booking::create([
                ...$validated,
                'user_id' => $request->user()->getAuthIdentifier(),
                'document_path' => $documentPath,
            ]);

            $this->recordStatusHistory(
                $booking->id,
                $request->user()->getAuthIdentifier(),
                null,
                'pending'
            );
        });

        return redirect()->route('mahasiswa.riwayat')->with('success', 'Pengajuan peminjaman berhasil dikirim.');
    }

    public function update(Request $request, Booking $booking): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user !== null && $user->role === UserRole::Admin, 403);

        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
            'rejection_note' => ['required_if:status,rejected', 'nullable', 'string', 'max:1000'],
        ]);

        abort_unless($booking->status === 'pending', 409, 'Hanya pengajuan pending yang dapat diproses.');

        if ($validated['status'] === 'approved') {
            $approvedConflict = Booking::query()
                ->where('id', '!=', $booking->id)
                ->where('room_id', $booking->room_id)
                ->where('status', 'approved')
                ->get()
                ->first(fn (Booking $candidate): bool => $this->hasScheduleOverlap($booking, $candidate));

            abort_if(
                $approvedConflict !== null,
                422,
                'Pengajuan bertabrakan dengan jadwal yang sudah disetujui.'
            );
        }

        DB::transaction(function () use ($booking, $validated, $user): void {
            $previousStatus = $booking->status;

            $booking->status = $validated['status'];
            $booking->rejection_note = $validated['status'] === 'rejected'
                ? $validated['rejection_note']
                : null;
            $booking->save();

            $this->recordStatusHistory(
                $booking->id,
                $user->getAuthIdentifier(),
                $previousStatus,
                $validated['status']
            );

            if ($validated['status'] === 'approved') {
                $pendingConflicts = Booking::query()
                    ->where('id', '!=', $booking->id)
                    ->where('room_id', $booking->room_id)
                    ->where('status', 'pending')
                    ->get()
                    ->filter(fn (Booking $candidate): bool => $this->hasScheduleOverlap($booking, $candidate));

                foreach ($pendingConflicts as $pendingConflict) {
                    $pendingPreviousStatus = $pendingConflict->status;
                    $pendingConflict->status = 'rejected';
                    $pendingConflict->rejection_note = 'Otomatis ditolak karena jadwal bertabrakan dengan pengajuan yang disetujui.';
                    $pendingConflict->save();

                    $this->recordStatusHistory(
                        $pendingConflict->id,
                        $user->getAuthIdentifier(),
                        $pendingPreviousStatus,
                        'rejected'
                    );
                }
            }
        });

        $message = $validated['status'] === 'approved'
            ? 'Pengajuan peminjaman berhasil disetujui.'
            : 'Pengajuan peminjaman berhasil ditolak.';

        return redirect()->to(route('admin.dashboard').'#review')->with('success', $message);
    }

    public function destroy(Request $request, Booking $booking): RedirectResponse
    {
        $this->ensureCanManage($request, $booking);

        $userId = $request->user()->getAuthIdentifier();

        DB::transaction(function () use ($booking, $userId): void {
            $previousStatus = $booking->status;
            $booking->status = 'cancelled';
            $booking->save();

            DB::table('status_histories')->insert([
                'booking_id' => $booking->id,
                'changed_by' => $userId,
                'prev_status' => $previousStatus,
                'new_status' => 'cancelled',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()->route('mahasiswa.riwayat')->with('success', 'Pengajuan peminjaman berhasil dibatalkan.');
    }

    private function ensureCanManage(Request $request, Booking $booking): void
    {
        $user = $request->user();

        abort_unless(
            $user !== null && (string) $booking->user_id === (string) $user->getAuthIdentifier(),
            404
        );

        abort_unless($booking->status === 'pending', 403, 'Hanya pengajuan pending yang dapat diubah atau dibatalkan.');
    }

    private function ensureCanView(Request $request, Booking $booking): void
    {
        $user = $request->user();

        abort_unless(
            $user !== null
                && ($user->role === UserRole::Admin
                    || (string) $booking->user_id === (string) $user->getAuthIdentifier()),
            403
        );
    }

    private function hasScheduleOverlap(Booking $first, Booking $second): bool
    {
        $firstStart = strtotime("{$first->start_date} {$first->start_time}");
        $firstEnd = strtotime("{$first->end_date} {$first->end_time}");
        $secondStart = strtotime("{$second->start_date} {$second->start_time}");
        $secondEnd = strtotime("{$second->end_date} {$second->end_time}");

        return $firstStart < $secondEnd && $firstEnd > $secondStart;
    }

    private function recordStatusHistory(
        int $bookingId,
        int $changedBy,
        ?string $previousStatus,
        string $newStatus
    ): void {
        DB::table('status_histories')->insert([
            'booking_id' => $bookingId,
            'changed_by' => $changedBy,
            'prev_status' => $previousStatus,
            'new_status' => $newStatus,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
