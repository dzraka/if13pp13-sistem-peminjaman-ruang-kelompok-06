@extends('layouts.dashboard')

@section('sidebar-menu')
    @include('mahasiswa.partials.sidebar')
@endsection

@section('content')
    <section class="dashboard-view page-content-stack" aria-labelledby="room-classes-title">
        <header class="page-heading">
            <div>
                <p class="page-eyebrow">Daftar ruangan</p>
                <h1 id="room-classes-title">Jadwal kelas dan penggunaan ruangan</h1>
                <p>{{ $room['name'] }} - {{ $room['building'] }} - Kapasitas {{ $room['capacity'] }}</p>
            </div>
            <a class="btn-secondary" href="{{ route('mahasiswa.ruangan.index', ['date' => $selectedDate]) }}">
                <i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali ke daftar ruangan
            </a>
        </header>

        <section class="surface-card">
            <div class="surface-header">
                <div>
                    <h2>Jadwal {{ $room['name'] }}</h2>
                    <p>{{ \Illuminate\Support\Carbon::parse($selectedDate)->locale('id')->translatedFormat('l, d M Y') }}</p>
                </div>
                <form class="room-date-navigation" method="GET" action="{{ route('mahasiswa.ruangan.kelas', $room['id']) }}">
                    <label class="visually-hidden" for="room-classes-date">Tanggal jadwal kelas</label>
                    <input class="control" id="room-classes-date" name="date" type="date" value="{{ $selectedDate }}">
                    <button class="btn-primary" type="submit">Lihat jadwal</button>
                </form>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col">Waktu</th>
                            <th scope="col">Kegiatan / kelas</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($schedules as $schedule)
                            <tr @class([
                                'room-schedule-detail-row',
                                'bg-blue-50' => $selectedHour !== null && (int) substr($schedule['start'], 0, 2) <= $selectedHour && (int) substr($schedule['end'], 0, 2) > $selectedHour,
                            ])>
                                <td>{{ $schedule['start'] }} - {{ $schedule['end'] }}</td>
                                <td>{{ $schedule['activity'] }}</td>
                                <td><span class="status {{ $schedule['status'] }}">{{ $schedule['status_label'] }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">
                                    <div class="empty-state">Tidak ada jadwal kelas atau penggunaan ruangan pada tanggal ini.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="surface-body">
                @if ($room['has_dummy'])
                    <p class="field-hint">Jadwal kelas reguler yang belum terhubung ke data akademik ditampilkan sebagai informasi sementara.</p>
                @endif
                <a class="btn-primary" href="{{ route('mahasiswa.peminjaman.create', ['room_id' => $room['id']]) }}">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i> Ajukan ruangan ini
                </a>
            </div>
        </section>
    </section>
@endsection
