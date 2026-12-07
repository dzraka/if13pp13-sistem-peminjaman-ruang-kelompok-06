<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingRequest;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $bookings = Booking::query()->with('room')->where('user_id', $request->user()->getAuthIdentifier())->latest()->get();

        return view('riwayat-pengajuan', compact('bookings'));
    }

    public function create(): View
    {
        $rooms = Room::query()->where('status', 'active')->orderBy('name')->get();

        return view('form-peminjaman', compact('rooms'));
    }

    public function downloadDocument(Booking $booking): StreamedResponse
    {
        $disk = Storage::disk('local');
        abort_unless($disk->exists($booking->document_path), 404);

        return $disk->download($booking->document_path, basename($booking->document_path));
    }

    public function store(BookingRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $documentPath = $validated['document']->store('bookings', 'local');

        if ($documentPath === false) {
            return back()->withErrors(['document' => 'Dokumen gagal disimpan.'])->withInput();
        }

        unset($validated['document']);

        Booking::create([
            ...$validated,
            'user_id' => $request->user()->getAuthIdentifier(),
            'document_path' => $documentPath,
        ]);

        return redirect()->to(route('mahasiswa.dashboard').'#history')->with('success', 'Pengajuan peminjaman berhasil dikirim.');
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

        return redirect()->to(route('mahasiswa.dashboard').'#history')->with('success', 'Pengajuan peminjaman berhasil dibatalkan.');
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
}
