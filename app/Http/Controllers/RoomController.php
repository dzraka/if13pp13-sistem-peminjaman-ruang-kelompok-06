<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\UserRole;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoomController extends Controller
{
    /**
     * Get all rooms
     *
     * Mendapatkan semua daftar ruangan
     */
    public function index(): View
    {
        $rooms = Room::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        $role = $this->currentRole();

        return view('ruangan.index', [
            'rooms' => $rooms,
            'dashboardRole' => $role,
        ]);
    }

    /**
     * Get room detail
     *
     * Melihat detail ruangan berdasarkan id
     */
    public function roomDetail(Room $room): View
    {
        $schedules = $room->bookings()
            ->whereIn('status', ['pending', 'approved'])
            ->orderBy('start_date')
            ->orderBy('start_time')
            ->get();

        $role = $this->currentRole();

        return view('ruangan.show', [
            'room' => $room,
            'schedules' => $schedules,
            'dashboardRole' => $role,
        ]);
    }

    public function availability(Request $request, Room $room): JsonResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'required_with:start_time', 'date_format:H:i'],
        ]);

        if ($room->status !== 'active') {
            return response()->json([
                'room_id' => $room->id,
                'date' => $validated['date'],
                'status' => 'inactive',
                'schedules' => [],
            ]);
        }

        $query = $room->bookings()
            ->whereIn('status', ['pending', 'approved'])
            ->whereDate('start_date', '<=', $validated['date'])
            ->whereDate('end_date', '>=', $validated['date'])
            ->orderBy('start_time');

        $schedules = $query->get();

        $status = 'available';
        $matchingSchedules = $schedules;

        if (isset($validated['start_time']) && isset($validated['end_time'])) {
            $requestedStart = "{$validated['date']} {$validated['start_time']}:00";
            $requestedEnd = "{$validated['date']} {$validated['end_time']}:00";
            $matchingSchedules = $schedules->filter(function ($booking) use ($requestedStart, $requestedEnd): bool {
                $bookingStart = "{$booking->start_date} {$booking->start_time}";
                $bookingEnd = "{$booking->end_date} {$booking->end_time}";

                return strtotime($bookingStart) < strtotime($requestedEnd)
                    && strtotime($bookingEnd) > strtotime($requestedStart);
            });
        }

        if ($matchingSchedules->contains('status', 'approved')) {
            $status = 'booked';
        } elseif ($matchingSchedules->contains('status', 'pending')) {
            $status = 'pending';
        }

        return response()->json([
            'room_id' => $room->id,
            'date' => $validated['date'],
            'status' => $status,
            'schedules' => $matchingSchedules->map(fn ($booking) => [
                'id' => $booking->id,
                'activity_name' => $booking->activity_name,
                'start_date' => $booking->start_date,
                'end_date' => $booking->end_date,
                'start_time' => substr((string) $booking->start_time, 0, 5),
                'end_time' => substr((string) $booking->end_time, 0, 5),
                'status' => $booking->status,
            ])->values(),
        ]);
    }

    private function currentRole(): string
    {
        $user = auth()->user();

        return $user?->role === UserRole::Admin ? 'admin' : 'mahasiswa';
    }
}
