<?php

namespace App\Http\Controllers;

use App\UserRole;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $isAdmin = $user->role === UserRole::Admin;

        return $isAdmin ? $this->adminIndex($request) : $this->mahasiswaIndex($request);
    }

    public function adminIndex(Request $request): View
    {
        $user = $request->user();
        $bookingsQuery = DB::table('bookings');

        $totalBookings = (clone $bookingsQuery)->count();
        $pendingBookings = (clone $bookingsQuery)->where('status', 'pending')->count();
        $approvedBookings = (clone $bookingsQuery)->where('status', 'approved')->count();
        $bookingRows = (clone $bookingsQuery)
            ->join('rooms', 'bookings.room_id', '=', 'rooms.id')
            ->join('users', 'bookings.user_id', '=', 'users.id')
            ->select([
                'bookings.id',
                'bookings.activity_name',
                'bookings.start_date',
                'bookings.end_date',
                'bookings.start_time',
                'bookings.end_time',
                'bookings.participant_count',
                'bookings.status',
                'rooms.name as room_name',
                'rooms.location as room_location',
                'users.name as applicant_name',
            ])
            ->orderByDesc('bookings.start_date')
            ->orderByDesc('bookings.start_time')
            ->get()
            ->map(fn (object $booking): array => [
                'room' => $booking->room_name,
                'location' => match ($booking->room_location) {
                    'kampus_a' => 'Kampus A',
                    'kampus_b' => 'Kampus B',
                    default => $booking->room_location,
                },
                'date' => $this->formatBookingDate($booking->start_date, $booking->end_date),
                'time' => $this->formatBookingTime($booking->start_time, $booking->end_time),
                'activity' => $booking->activity_name,
                'organizer' => $booking->applicant_name.' · '.$booking->participant_count.' peserta',
                'id' => $booking->id,
                'status' => $booking->status,
                'status_label' => match ($booking->status) {
                    'pending' => 'Menunggu',
                    'approved' => 'Disetujui',
                    'rejected' => 'Ditolak',
                    'cancelled' => 'Dibatalkan',
                    default => ucfirst($booking->status),
                },
            ]);

        $upcomingBooking = (clone $bookingsQuery)
            ->join('rooms', 'bookings.room_id', '=', 'rooms.id')
            ->select([
                'bookings.activity_name',
                'bookings.start_date',
                'bookings.start_time',
                'bookings.end_time',
                'rooms.name as room_name',
            ])
            ->where('bookings.status', 'approved')
            ->where('bookings.start_date', '>=', now()->toDateString())
            ->orderBy('bookings.start_date')
            ->orderBy('bookings.start_time')
            ->first();

        if ($upcomingBooking) {
            $upcomingDate = Carbon::parse($upcomingBooking->start_date)->locale('id');
            $upcomingBooking = [
                'month' => $upcomingDate->translatedFormat('M'),
                'day' => $upcomingDate->format('d'),
                'activity' => $upcomingBooking->activity_name,
                'room' => $upcomingBooking->room_name,
                'time' => $this->formatBookingTime($upcomingBooking->start_time, $upcomingBooking->end_time),
            ];
        }

        $pendingQueue = (clone $bookingsQuery)
            ->join('rooms', 'bookings.room_id', '=', 'rooms.id')
            ->join('users', 'bookings.user_id', '=', 'users.id')
            ->select([
                'bookings.id',
                'bookings.activity_name',
                'bookings.start_date',
                'bookings.start_time',
                'bookings.end_time',
                'rooms.name as room_name',
                'users.name as applicant_name',
            ])
            ->where('bookings.status', 'pending')
            ->orderBy('bookings.created_at')
            ->get();

        $rooms = DB::table('rooms')->where('status', 'active')->orderBy('name')->get();

        return view('dashboard.admin', [
            'user' => $user,
            'isAdmin' => true,
            'totalBookings' => $totalBookings,
            'pendingBookings' => $pendingBookings,
            'approvedBookings' => $approvedBookings,
            'bookingRows' => $bookingRows,
            'upcomingBooking' => $upcomingBooking,
            'pendingQueue' => $pendingQueue,
            'rooms' => $rooms,
        ]);
    }

    public function mahasiswaIndex(Request $request): View
    {
        $user = $request->user();
        $bookingsQuery = DB::table('bookings')->where('user_id', $user->id);

        $totalBookings = (clone $bookingsQuery)->count();
        $pendingBookings = (clone $bookingsQuery)->where('status', 'pending')->count();
        $approvedBookings = (clone $bookingsQuery)->where('status', 'approved')->count();
        $bookingRows = (clone $bookingsQuery)
            ->join('rooms', 'bookings.room_id', '=', 'rooms.id')
            ->join('users', 'bookings.user_id', '=', 'users.id')
            ->select([
                'bookings.id',
                'bookings.activity_name',
                'bookings.start_date',
                'bookings.end_date',
                'bookings.start_time',
                'bookings.end_time',
                'bookings.participant_count',
                'bookings.status',
                'rooms.name as room_name',
                'rooms.location as room_location',
                'users.name as applicant_name',
            ])
            ->orderByDesc('bookings.created_at')
            ->get()
            ->map(fn (object $booking): array => [
                'id' => $booking->id,
                'room' => $booking->room_name,
                'location' => match ($booking->room_location) {
                    'kampus_a' => 'Kampus A',
                    'kampus_b' => 'Kampus B',
                    default => $booking->room_location,
                },
                'date' => $this->formatBookingDate($booking->start_date, $booking->end_date),
                'time' => $this->formatBookingTime($booking->start_time, $booking->end_time),
                'activity' => $booking->activity_name,
                'organizer' => $booking->applicant_name.' · '.$booking->participant_count.' peserta',
                'status' => $booking->status,
                'status_label' => match ($booking->status) {
                    'pending' => 'Menunggu',
                    'approved' => 'Disetujui',
                    'rejected' => 'Ditolak',
                    'cancelled' => 'Dibatalkan',
                    default => ucfirst($booking->status),
                },
            ]);

        $upcomingBooking = (clone $bookingsQuery)
            ->join('rooms', 'bookings.room_id', '=', 'rooms.id')
            ->select([
                'bookings.activity_name',
                'bookings.start_date',
                'bookings.start_time',
                'bookings.end_time',
                'rooms.name as room_name',
            ])
            ->where('bookings.status', 'approved')
            ->where('bookings.start_date', '>=', now()->toDateString())
            ->orderBy('bookings.start_date')
            ->orderBy('bookings.start_time')
            ->first();

        if ($upcomingBooking) {
            $upcomingDate = Carbon::parse($upcomingBooking->start_date)->locale('id');
            $upcomingBooking = [
                'month' => $upcomingDate->translatedFormat('M'),
                'day' => $upcomingDate->format('d'),
                'activity' => $upcomingBooking->activity_name,
                'room' => $upcomingBooking->room_name,
                'time' => $this->formatBookingTime($upcomingBooking->start_time, $upcomingBooking->end_time),
            ];
        }

        $rooms = DB::table('rooms')->where('status', 'active')->orderBy('name')->get();
        $notifications = DB::table('notifications')
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->limit(8)
            ->get();

        return view('dashboard.mahasiswa', [
            'user' => $user,
            'isAdmin' => false,
            'totalBookings' => $totalBookings,
            'pendingBookings' => $pendingBookings,
            'approvedBookings' => $approvedBookings,
            'bookingRows' => $bookingRows,
            'upcomingBooking' => $upcomingBooking,
            'rooms' => $rooms,
            'notifications' => $notifications,
        ]);
    }

    private function formatBookingDate(string $startDate, string $endDate): string
    {
        $start = Carbon::parse($startDate)->locale('id');
        $end = Carbon::parse($endDate)->locale('id');

        if ($start->isSameDay($end)) {
            return $start->translatedFormat('d M Y');
        }

        return $start->translatedFormat('d M').' – '.$end->translatedFormat('d M Y');
    }

    private function formatBookingTime(string $startTime, string $endTime): string
    {
        $start = Carbon::parse($startTime)->format('H.i');
        $end = Carbon::parse($endTime)->format('H.i');

        return $start.'–'.$end.' WIB';
    }
}
