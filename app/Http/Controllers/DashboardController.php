<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\UserRole;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $data = $this->dashboardData($request);
        $data['studentPage'] = $data['user']->role === UserRole::Mahasiswa ? 'dashboard' : null;

        return view('dashboard', $data);
    }

    public function studentPage(Request $request, string $page): View
    {
        abort_unless($request->user()?->role === UserRole::Mahasiswa, 403);
        abort_unless(in_array($page, ['booking', 'rooms', 'history', 'notifications'], true), 404);

        $selectedRoomDate = now()->toDateString();
        if ($page === 'rooms') {
            $validated = $request->validate([
                'date' => ['nullable', 'date_format:Y-m-d'],
            ]);
            $selectedRoomDate = $validated['date'] ?? $selectedRoomDate;
        }

        $data = $this->dashboardData($request, $page === 'rooms');
        $data['studentPage'] = $page;

        if ($page === 'rooms') {
            $data['selectedRoomDate'] = $selectedRoomDate;
        }

        return view('dashboard', $data);
    }

    public function roomClasses(Request $request, Room $room): View
    {
        abort_unless($request->user()?->role === UserRole::Mahasiswa, 403);

        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
            'hour' => ['nullable', 'integer', 'between:6,20'],
        ]);
        $selectedDate = $validated['date'] ?? now()->toDateString();
        $data = $this->dashboardData($request, true);
        $roomDetails = collect($data['roomCatalog'])->firstWhere('id', $room->id);

        abort_unless(is_array($roomDetails), 404);

        $selectedWeekday = Carbon::parse($selectedDate)->locale('id')->translatedFormat('l');
        $schedules = collect($roomDetails['schedules'])
            ->filter(function (array $schedule) use ($selectedDate, $selectedWeekday): bool {
                if ($schedule['is_dummy']) {
                    return Str::lower($schedule['day']) === Str::lower($selectedWeekday);
                }

                return $schedule['date_iso'] <= $selectedDate
                    && ($schedule['date_end_iso'] ?: $schedule['date_iso']) >= $selectedDate;
            })
            ->map(function (array $schedule) use ($selectedDate): array {
                if (! $schedule['is_dummy']) {
                    $schedule['start'] = $selectedDate > $schedule['date_iso'] ? '00:00' : $schedule['start'];
                    $schedule['end'] = $selectedDate < $schedule['date_end_iso'] ? '24:00' : $schedule['end'];
                }

                return $schedule;
            })
            ->sortBy('start')
            ->values()
            ->all();

        return view('mahasiswa.room-classes', [
            'dashboardRole' => 'mahasiswa',
            'room' => $roomDetails,
            'schedules' => $schedules,
            'selectedDate' => $selectedDate,
            'selectedHour' => isset($validated['hour']) ? (int) $validated['hour'] : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function dashboardData(Request $request, bool $includeRoomCatalog = false): array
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
                'time' => $startTime.' - '.$endTime,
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

        $roomBookings = Booking::query()
            ->with('room')
            ->whereIn('status', ['pending', 'approved'])
            ->orderBy('start_date')
            ->orderBy('start_time')
            ->get()
            ->map(function (Booking $booking): array {
                $startDate = Carbon::parse($booking->start_date)->locale('id');
                $endDate = Carbon::parse($booking->end_date)->locale('id');
                $dateLabel = $startDate->translatedFormat('d M Y')
                    .($startDate->isSameDay($endDate) ? '' : '–'.$endDate->translatedFormat('d M Y'));

                return [
                    'room' => $booking->room?->name ?? '—',
                    'activity' => $booking->activity_name,
                    'day' => $startDate->translatedFormat('l'),
                    'date_label' => $dateLabel,
                    'date_iso' => $startDate->toDateString(),
                    'date_end_iso' => $endDate->toDateString(),
                    'start' => Carbon::parse($booking->start_time)->format('H:i'),
                    'end' => Carbon::parse($booking->end_time)->format('H:i'),
                    'status' => $booking->status,
                    'status_label' => $booking->status === 'approved' ? 'Dipinjam' : 'Menunggu',
                    'is_dummy' => false,
                ];
            })->all();

        $studentBookingCount = count($dashboardBookings);
        $studentPendingCount = count(array_filter($dashboardBookings, fn (array $booking): bool => $booking['status'] === 'pending'));
        $studentApprovedCount = count(array_filter($dashboardBookings, fn (array $booking): bool => $booking['status'] === 'approved'));
        $data = compact(
            'bookings',
            'dashboardBookings',
            'rooms',
            'roomBookings',
            'user',
            'studentBookingCount',
            'studentPendingCount',
            'studentApprovedCount',
        );
        $data['studentName'] = $user->name;
        $data['studentBookings'] = $dashboardBookings;

        return $includeRoomCatalog
            ? [...$data, ...$this->buildRoomCatalog($rooms, $roomBookings)]
            : $data;
    }

    /**
     * @param  Collection<int, Room>  $rooms
     * @param  array<int, array<string, mixed>>  $roomBookings
     * @return array{roomCatalog: array<int, array<string, mixed>>}
     */
    private function buildRoomCatalog(Collection $rooms, array $roomBookings): array
    {
        $realRoomSchedules = collect($roomBookings)->groupBy('room');
        $dayOrder = ['Senin' => 1, 'Selasa' => 2, 'Rabu' => 3, 'Kamis' => 4, 'Jumat' => 5, 'Sabtu' => 6, 'Minggu' => 7];
        $daysPool = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $timeSlots = [
            ['start' => '07:30', 'end' => '09:10'],
            ['start' => '09:30', 'end' => '11:10'],
            ['start' => '13:00', 'end' => '14:40'],
            ['start' => '15:00', 'end' => '16:40'],
        ];
        $coursePools = [
            'komputer' => ['Praktikum Pemrograman Web', 'Praktikum Basis Data', 'Praktikum Jaringan Komputer', 'Praktikum Struktur Data', 'Praktikum Sistem Operasi'],
            'multimedia' => ['Praktikum Desain Antarmuka', 'Produksi Multimedia', 'Komputer Grafik', 'Animasi Digital', 'Fotografi & Videografi'],
            'auditorium' => ['Kuliah Umum Fakultas', 'Seminar Teknologi Kampus', 'Rapat Akbar Ormawa'],
            'diskusi' => ['Diskusi Tugas Akhir', 'Bimbingan Kelompok', 'Presentasi Proyek Mahasiswa'],
            'reguler' => ['Algoritma & Pemrograman', 'Matematika Teknik', 'Statistika Dasar', 'Manajemen Proyek TI', 'Analisis & Desain Sistem', 'Rekayasa Perangkat Lunak', 'Bahasa Inggris Akademik', 'Kewirausahaan Teknologi'],
        ];

        $roomSchedulesByName = [];

        foreach ($rooms as $roomIndex => $room) {
            $existingSchedules = $realRoomSchedules->get($room->name);

            if ($existingSchedules && $existingSchedules->isNotEmpty()) {
                $entries = $existingSchedules->values()->all();
            } else {
                $roomNameLower = Str::lower($room->name);
                $poolKey = match (true) {
                    str_contains($roomNameLower, 'komputer') || str_contains($roomNameLower, 'virtual') => 'komputer',
                    str_contains($roomNameLower, 'multimedia') => 'multimedia',
                    str_contains($roomNameLower, 'auditorium') => 'auditorium',
                    str_contains($roomNameLower, 'diskusi') => 'diskusi',
                    default => 'reguler',
                };
                $courses = $coursePools[$poolKey];
                $slotCount = $poolKey === 'auditorium' ? 2 : 3;
                $entries = [];

                for ($i = 0; $i < $slotCount; $i++) {
                    $day = $daysPool[($roomIndex + $i * 2) % count($daysPool)];
                    $slot = $timeSlots[($roomIndex + $i) % count($timeSlots)];
                    $course = $courses[($roomIndex + $i) % count($courses)];

                    $entries[] = [
                        'room' => $room->name,
                        'activity' => $course.' (Dummy)',
                        'day' => $day,
                        'date_label' => $day,
                        'date_iso' => '',
                        'date_end_iso' => '',
                        'start' => $slot['start'],
                        'end' => $slot['end'],
                        'status' => 'class',
                        'status_label' => 'Kelas reguler',
                        'is_dummy' => true,
                    ];
                }
            }

            usort($entries, fn (array $first, array $second): int => [
                $dayOrder[$first['day']] ?? 99,
                $first['date_iso'],
                $first['start'],
            ] <=> [
                $dayOrder[$second['day']] ?? 99,
                $second['date_iso'],
                $second['start'],
            ]);

            $roomSchedulesByName[$room->name] = $entries;
        }

        $roomCatalog = $rooms->map(function (Room $room) use ($roomSchedulesByName): array {
            $schedules = $roomSchedulesByName[$room->name] ?? [];
            $hasDummy = count(array_filter($schedules, fn (array $item): bool => (bool) ($item['is_dummy'] ?? false))) > 0;

            return [
                'id' => $room->id,
                'name' => $room->name,
                'building' => $room->location === 'kampus_a' ? 'Gedung Kampus A' : 'Gedung Kampus B',
                'capacity' => $room->capacity.' orang',
                'facilities' => 'Fasilitas ruang kampus',
                'schedules' => $schedules,
                'schedule_count' => count($schedules),
                'has_dummy' => $hasDummy,
            ];
        })->all();

        return compact('roomCatalog');
    }
}
