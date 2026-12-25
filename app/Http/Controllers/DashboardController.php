<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        abort_unless($user !== null, 401);

        $rooms = Room::query()->where('status', 'active')->orderBy('name')->get();

        $bookings = match ($user->role) {
            UserRole::Admin => Booking::with(['user', 'room'])->latest()->get(),
            UserRole::Mahasiswa => Booking::with(['user', 'room'])->where('user_id', $user->getAuthIdentifier())->latest()->get(),
        };

        $dashboardBookings = $bookings->map(function (Booking $booking): array {
            $startDate = Carbon::parse($booking->start_date);
            $endDate = Carbon::parse($booking->end_date);
            $startTime = Carbon::parse($booking->start_time)->format('H:i');
            $endTime = Carbon::parse($booking->end_time)->format('H:i');
            $statusLabel = match ($booking->status) {
                'pending' => 'Pengajuan',
                'approved' => 'Disetujui',
                'rejected' => 'Ditolak',
                'cancelled' => 'Dibatalkan',
            };
            $department = $booking->user?->department;

            return [
                'id' => $booking->id,
                'student' => $booking->user?->name ?? '—',
                'nim' => $booking->user?->nim ?? '—',
                'department' => $department?->value ? Str::headline($department->value) : '—',
                'activity' => $booking->activity_name,
                'room' => $booking->room?->name ?? '—',
                'date' => $startDate->locale('id')->translatedFormat('d M Y')
                    .($startDate->isSameDay($endDate) ? '' : '–'.$endDate->locale('id')->translatedFormat('d M Y')),
                'time' => str_replace(':', '.', $startTime).'–'.str_replace(':', '.', $endTime),
                'participants' => $booking->participant_count.' peserta',
                'participants_admin' => $booking->participant_count.' orang',
                'status' => $booking->status,
                'status_label' => $statusLabel,
                'description' => $booking->activity_description,
                'rejection_reason' => $booking->rejection_note ?? '',
                'document' => basename($booking->document_path),
                'date_iso' => $startDate->toDateString(),
                'start_time' => $startTime,
                'end_time' => $endTime,
                'submitted_at' => $booking->created_at->toIso8601String(),
            ];
        })->all();

        return view('dashboard', compact('bookings', 'dashboardBookings', 'rooms', 'user'));
    }
}
