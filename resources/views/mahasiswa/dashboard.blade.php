@extends('layouts.dashboard')

@section('sidebar-menu')
    <a href="#dashboard" class="is-active" aria-current="page">
        <i class="bi bi-grid" aria-hidden="true"></i>
        <span>Dashboard</span>
    </a>
    <a href="#booking">
        <i class="bi bi-file-earmark-plus" aria-hidden="true"></i>
        <span>Ajukan Peminjaman</span>
    </a>
    <a href="#rooms">
        <i class="bi bi-door-open" aria-hidden="true"></i>
        <span>Daftar Ruangan</span>
    </a>
    <a href="#history">
        <i class="bi bi-clock-history" aria-hidden="true"></i>
        <span>Riwayat Pengajuan</span>
    </a>
    <a href="#notifications">
        <i class="bi bi-bell" aria-hidden="true"></i>
        <span>Notifikasi</span>
        <span class="menu-count" data-notification-count>2</span>
    </a>
@endsection

@section('content')
@php
    $studentName = Auth::user()?->name ?? 'Mahasiswa';
    $studentBookings = [
        [
            'activity' => 'Workshop UX/UI Dasar',
            'room' => 'Ruang A-201',
            'date' => '30 Nov 2026',
            'time' => '09.00–12.00',
            'participants' => '30 peserta',
            'status' => 'pending',
            'status_label' => 'Pengajuan',
            'description' => 'Workshop pengenalan UX research dan dasar antarmuka untuk anggota komunitas desain.',
            'date_iso' => '2026-11-30',
            'start_time' => '09:00',
            'end_time' => '12:00',
            'requested_at' => '2026-11-27T08:15:00',
        ],
        [
            'activity' => 'Diskusi Proyek Akhir',
            'room' => 'Ruang A-102',
            'date' => '27 Nov 2026',
            'time' => '10.00–12.00',
            'participants' => '8 peserta',
            'status' => 'approved',
            'status_label' => 'Disetujui',
            'description' => 'Diskusi kelompok dan konsultasi progres tugas akhir.',
            'date_iso' => '2026-11-27',
            'start_time' => '10:00',
            'end_time' => '12:00',
            'requested_at' => '2026-11-26T14:20:00',
        ],
        [
            'activity' => 'Rapat Himpunan Mahasiswa',
            'room' => 'Ruang B-301',
            'date' => '18 Nov 2026',
            'time' => '13.00–15.00',
            'participants' => '25 peserta',
            'status' => 'rejected',
            'status_label' => 'Ditolak',
            'description' => 'Rapat koordinasi program kerja Himpunan Mahasiswa Sistem Informasi.',
            'rejection_reason' => 'Dokumen kegiatan belum menjelaskan kebutuhan penggunaan ruang.',
            'date_iso' => '2026-11-18',
            'start_time' => '13:00',
            'end_time' => '15:00',
            'requested_at' => '2026-11-16T10:05:00',
        ],
    ];

    $roomCatalog = [
        ['name' => 'Ruang A-201', 'building' => 'Gedung A · Lantai 2', 'capacity' => '40 orang', 'facilities' => 'Proyektor · Papan tulis · AC'],
        ['name' => 'Ruang A-102', 'building' => 'Gedung A · Lantai 1', 'capacity' => '24 orang', 'facilities' => 'Layar presentasi · Papan tulis'],
        ['name' => 'Ruang B-301', 'building' => 'Gedung B · Lantai 3', 'capacity' => '50 orang', 'facilities' => 'Proyektor · Audio · AC'],
        ['name' => 'Ruang B-203', 'building' => 'Gedung B · Lantai 2', 'capacity' => '30 orang', 'facilities' => 'Papan tulis · AC'],
        ['name' => 'Ruang C-202', 'building' => 'Gedung C · Lantai 2', 'capacity' => '60 orang', 'facilities' => 'Proyektor · Audio · Tata ruang fleksibel'],
        ['name' => 'Ruang C-105', 'building' => 'Gedung C · Lantai 1', 'capacity' => '20 orang', 'facilities' => 'Layar presentasi · AC'],
    ];

    $roomSchedule = [
        ['room' => 'Ruang A-201', 'activity' => 'Kelas Reguler · Basis Data', 'date' => '2026-11-30', 'date_label' => '30 Nov 2026', 'start' => '08:00', 'end' => '09:00', 'status' => 'class', 'status_label' => 'Kelas reguler', 'queue' => null],
        ['room' => 'Ruang A-201', 'activity' => 'Pengajuan peminjaman', 'date' => '2026-11-30', 'date_label' => '30 Nov 2026', 'start' => '09:00', 'end' => '12:00', 'status' => 'pending', 'status_label' => 'Menunggu'],
        ['room' => 'Ruang A-201', 'activity' => 'Pengajuan peminjaman', 'date' => '2026-11-30', 'date_label' => '30 Nov 2026', 'start' => '09:00', 'end' => '12:00', 'status' => 'pending', 'status_label' => 'Menunggu'],
        ['room' => 'Ruang A-201', 'activity' => 'Ruang telah dipinjam', 'date' => '2026-11-30', 'date_label' => '30 Nov 2026', 'start' => '13:00', 'end' => '15:00', 'status' => 'approved', 'status_label' => 'Dipinjam', 'queue' => null],
        ['room' => 'Ruang A-102', 'activity' => 'Kelas Reguler · Analisis Sistem', 'date' => '2026-11-30', 'date_label' => '30 Nov 2026', 'start' => '08:00', 'end' => '10:00', 'status' => 'class', 'status_label' => 'Kelas reguler', 'queue' => null],
        ['room' => 'Ruang A-102', 'activity' => 'Ruang telah dipinjam', 'date' => '2026-11-30', 'date_label' => '30 Nov 2026', 'start' => '10:00', 'end' => '12:00', 'status' => 'approved', 'status_label' => 'Dipinjam', 'queue' => null],
        ['room' => 'Ruang B-203', 'activity' => 'Kelas Reguler · Matematika Teknik', 'date' => '2026-11-30', 'date_label' => '30 Nov 2026', 'start' => '08:00', 'end' => '10:00', 'status' => 'class', 'status_label' => 'Kelas reguler', 'queue' => null],
        ['room' => 'Ruang C-105', 'activity' => 'Kelas Reguler · Pengantar Manajemen', 'date' => '2026-11-30', 'date_label' => '30 Nov 2026', 'start' => '13:00', 'end' => '15:00', 'status' => 'class', 'status_label' => 'Kelas reguler', 'queue' => null],
        ['room' => 'Ruang B-301', 'activity' => 'Pengajuan peminjaman', 'date' => '2026-12-01', 'date_label' => '1 Des 2026', 'start' => '13:00', 'end' => '15:00', 'status' => 'pending', 'status_label' => 'Menunggu'],
        ['room' => 'Ruang C-202', 'activity' => 'Ruang telah dipinjam', 'date' => '2026-12-04', 'date_label' => '4 Des 2026', 'start' => '14:00', 'end' => '16:00', 'status' => 'approved', 'status_label' => 'Dipinjam', 'queue' => null],
    ];
@endphp

<section class="dashboard-view page-content-stack" data-dashboard-view="dashboard" aria-labelledby="student-dashboard-title">
    <header class="dashboard-banner">
        <div class="dashboard-banner-copy">
            <span class="semester-pill">Tahun ajaran 2026/2027</span>
            <h1 id="student-dashboard-title">Halo, {{ $studentName }}!</h1>
            <p>Rencanakan kegiatan kampus dengan lebih tenang. Ajukan ruang, pantau kabar terbaru, dan lihat riwayat peminjamanmu dari satu tempat.</p>
        </div>
        <a class="btn-primary" href="#booking" data-view-link="booking">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
            Ajukan ruangan
        </a>
    </header>

    <div class="stats-grid" aria-label="Ringkasan pengajuan">
        <article class="stat-card">
            <div class="stat-card-top">
                <span class="stat-card-label">Total pengajuan</span>
                <span class="stat-card-icon" style="--tint:#fff1f1;--tone:#bd2634"><i class="bi bi-file-earmark-text" aria-hidden="true"></i></span>
            </div>
            <strong class="stat-card-value" data-student-total>3</strong>
            <span class="stat-card-footnote">Pengajuan pada semester ini</span>
        </article>
        <article class="stat-card">
            <div class="stat-card-top">
                <span class="stat-card-label">Menunggu persetujuan</span>
                <span class="stat-card-icon" style="--tint:#fff7e9;--tone:#ae751e"><i class="bi bi-hourglass-split" aria-hidden="true"></i></span>
            </div>
            <strong class="stat-card-value" data-student-pending>1</strong>
            <span class="stat-card-footnote">Sedang menunggu tinjauan admin</span>
        </article>
        <article class="stat-card">
            <div class="stat-card-top">
                <span class="stat-card-label">Disetujui</span>
                <span class="stat-card-icon" style="--tint:#eaf7ef;--tone:#318465"><i class="bi bi-check2" aria-hidden="true"></i></span>
            </div>
            <strong class="stat-card-value" data-student-approved>1</strong>
            <span class="stat-card-footnote">Kegiatan yang sudah dikonfirmasi</span>
        </article>
    </div>

    <div class="split-grid">
        <section class="surface-card">
            <div class="surface-header">
                <div>
                    <h2>Perkembangan pengajuan</h2>
                    <p>Ringkasan status pengajuan terakhirmu.</p>
                </div>
                <a class="btn-secondary" href="#history" data-view-link="history">Lihat riwayat</a>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col">Kegiatan</th>
                            <th scope="col">Ruangan &amp; jadwal</th>
                            <th scope="col">Status</th>
                            <th scope="col">Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (array_slice($studentBookings, 0, 3) as $booking)
                            <tr>
                                <td><span class="cell-main"><strong>{{ $booking['activity'] }}</strong><small>{{ $booking['participants'] }}</small></span></td>
                                <td><span class="cell-main"><strong>{{ $booking['room'] }}</strong><small>{{ $booking['date'] }} · {{ $booking['time'] }}</small></span></td>
                                <td><span class="status {{ $booking['status'] }}">{{ $booking['status_label'] }}</span></td>
                                <td>
                                    <button
                                        class="btn-quiet"
                                        type="button"
                                        data-open-details
                                        data-title="{{ $booking['activity'] }}"
                                        data-details="Ruangan: {{ $booking['room'] }}|Jadwal: {{ $booking['date'] }}, {{ $booking['time'] }} WIB|Peserta: {{ $booking['participants'] }}|Status: {{ $booking['status_label'] }}@if ($booking['status'] === 'rejected')|Alasan penolakan: {{ $booking['rejection_reason'] }}@endif|{{ $booking['description'] }}"
                                    >Lihat</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="table-footer"><p>3 pengajuan</p></div>
        </section>

        <aside class="stack">
            <section class="surface-card">
                <div class="surface-header">
                    <div>
                        <h2>Langkah berikutnya</h2>
                        <p>Hal yang bisa kamu siapkan sebelum kegiatan.</p>
                    </div>
                    <i class="bi bi-stars" aria-hidden="true"></i>
                </div>
                <div class="surface-body">
                    <div class="activity-list">
                        <div class="activity-item">
                            <span class="activity-icon"><i class="bi bi-file-earmark-check" aria-hidden="true"></i></span>
                            <span class="activity-copy"><strong>Lengkapi dokumen pendukung</strong><small>Pastikan surat kegiatan siap dilampirkan.</small></span>
                        </div>
                        <div class="activity-item">
                            <span class="activity-icon"><i class="bi bi-bell" aria-hidden="true"></i></span>
                            <span class="activity-copy"><strong>Pantau status pengajuan</strong><small>Periksa pembaruan sebelum jadwal kegiatan.</small></span>
                        </div>
                    </div>
                    <a class="btn-secondary" href="#notifications" data-view-link="notifications">Buka notifikasi</a>
                </div>
            </section>
            <div class="notice-card">
                <strong>Ingat sebelum mengirim.</strong><br>
                Pilih ruangan sesuai jumlah peserta, pastikan waktu kegiatan sudah tepat, dan lampirkan dokumen pengajuan yang diminta.
            </div>
        </aside>
    </div>
</section>

<section class="dashboard-view page-content-stack" data-dashboard-view="booking" hidden aria-labelledby="booking-page-title">
    <header class="page-heading">
        <div>
            <p class="page-eyebrow">Peminjaman ruang</p>
            <h1 id="booking-page-title">Ajukan penggunaan ruangan</h1>
            <p>Isi detail kegiatan dan jadwal yang kamu butuhkan untuk menyiapkan permohonan.</p>
        </div>
        <a class="btn-secondary" href="#dashboard" data-view-link="dashboard"><i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali</a>
    </header>

    <form class="surface-card" data-preview-form data-local-booking-form>
        <div class="surface-header">
            <div>
                <h2>Informasi kegiatan</h2>
                <p>Kolom bertanda * perlu dilengkapi pada formulir pengajuan.</p>
            </div>
            <span class="table-count">Langkah 1 dari 1</span>
        </div>
        <div class="surface-body page-content-stack">
            <div class="field-grid">
                <div class="field field-full">
                    <label for="activity-name">Nama kegiatan *</label>
                    <input class="control" id="activity-name" name="activity_name" type="text" placeholder="Masukkan nama kegiatan" required maxlength="120">
                </div>
                <div class="field">
                    <label for="activity-room">Pilihan ruangan *</label>
                    <select class="control-select" id="activity-room" name="room" required>
                        <option value="">Pilih ruangan</option>
                        @foreach ($roomCatalog as $room)
                            <option value="{{ $room['name'] }}">{{ $room['name'] }} · {{ $room['capacity'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="participant-count">Jumlah peserta *</label>
                    <input class="control" id="participant-count" name="participant_count" type="number" min="1" max="500" placeholder="Masukkan jumlah peserta" required>
                </div>
                <div class="field">
                    <label for="start-date">Tanggal mulai *</label>
                    <input class="control" id="start-date" name="start_date" type="date" required>
                </div>
                <div class="field">
                    <label for="start-time">Waktu mulai *</label>
                    <input class="control" id="start-time" name="start_time" type="time" required>
                </div>
                <div class="field">
                    <label for="end-time">Waktu selesai *</label>
                    <input class="control" id="end-time" name="end_time" type="time" required>
                </div>
                <div class="field field-full">
                    <label for="activity-description">Deskripsi kegiatan *</label>
                    <textarea class="control-textarea" id="activity-description" name="activity_description" placeholder="Jelaskan tujuan dan rangkaian kegiatan." required maxlength="2000"></textarea>
                </div>
                <div class="field field-full">
                    <label for="applicant-note">Catatan tambahan</label>
                    <textarea class="control-textarea" id="applicant-note" name="applicant_note" placeholder="Tambahkan kebutuhan atau informasi lain (opsional)." maxlength="1000"></textarea>
                </div>
                <div class="field field-full">
                    <label for="supporting-document">Dokumen pendukung *</label>
                    <input class="file-input" id="supporting-document" name="document" type="file" accept=".pdf,.doc,.docx" required data-file-input="#document-file-name">
                    <span class="field-hint" id="document-file-name">Format PDF atau Word.</span>
                </div>
            </div>

            <div class="notice-card">
            Jadwal dengan status Diterima tidak dapat dipilih. Beberapa pengajuan tetap dapat masuk antrean pada jadwal yang sama selama belum disetujui.
            </div>

            <div class="toolbar" style="justify-content:flex-end">
                <button class="btn-secondary" type="reset">Kosongkan</button>
                <button class="btn-primary" type="submit"><i class="bi bi-send" aria-hidden="true"></i> Kirim pengajuan</button>
            </div>
        </div>
    </form>
</section>

<section class="dashboard-view page-content-stack" data-dashboard-view="rooms" hidden aria-labelledby="rooms-page-title">
    <header class="page-heading">
        <div>
            <p class="page-eyebrow">Informasi fasilitas</p>
            <h1 id="rooms-page-title">Daftar &amp; ketersediaan ruangan</h1>
            <p>Lihat fasilitas semua ruangan dan periksa jadwal pengajuan yang tersedia.</p>
        </div>
        <a class="btn-primary" href="#booking" data-view-link="booking"><i class="bi bi-plus-lg" aria-hidden="true"></i> Ajukan ruangan</a>
    </header>

    <section class="surface-card">
        <div class="surface-header">
            <div>
                <h2>Semua ruangan</h2>
                <p>Informasi kapasitas, lokasi, dan fasilitas ruangan kampus.</p>
            </div>
            <label class="search-control">
                <span class="visually-hidden">Cari ruangan</span>
                <input class="control" type="search" placeholder="Cari nama, gedung, atau fasilitas..." data-room-search>
            </label>
        </div>
        <div class="surface-body">
            <div class="room-grid">
                @foreach ($roomCatalog as $room)
                    <article
                        class="room-card"
                        data-room-name="{{ \Illuminate\Support\Str::lower($room['name'].' '.$room['building'].' '.$room['capacity'].' '.$room['facilities']) }}"
                    >
                        <div class="room-card-top">
                            <span class="room-card-icon"><i class="bi bi-door-open" aria-hidden="true"></i></span>
                        </div>
                        <h3>{{ $room['name'] }}</h3>
                        <p>{{ $room['building'] }}</p>
                        <div class="room-card-meta">
                            <span><i class="bi bi-people" aria-hidden="true"></i> Kapasitas {{ $room['capacity'] }}</span>
                        </div>
                        <p style="margin-top:10px">{{ $room['facilities'] }}</p>
                        <button class="btn-quiet" type="button" data-select-room="{{ $room['name'] }}">Ajukan ruangan</button>
                    </article>
                @endforeach
            </div>
            <p class="empty-state" id="room-empty" hidden><i class="bi bi-search" aria-hidden="true"></i>Tidak ada ruangan yang cocok.</p>
        </div>
    </section>

    <section class="surface-card">
        <div class="surface-header">
            <div>
                <h2>Ketersediaan &amp; antrean</h2>
                <p>Jadwal kelas reguler, pengajuan, dan ruangan yang sudah dipinjam.</p>
            </div>
        </div>
        <div class="surface-body">
            <div class="field-grid" style="margin-bottom:20px">
                <div class="field">
                    <label for="availability-date">Tanggal penggunaan</label>
                    <input class="control" id="availability-date" type="date" value="2026-11-30" data-availability-date>
                </div>
                <div class="field">
                    <label for="availability-room">Ruangan</label>
                    <select class="control-select" id="availability-room" data-availability-room>
                        <option value="">Semua ruangan</option>
                        @foreach ($roomCatalog as $room)
                            <option value="{{ $room['name'] }}">{{ $room['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="availability-search">Cari jadwal</label>
                    <input class="control" id="availability-search" type="search" placeholder="Cari ruang atau waktu..." data-availability-search>
                </div>
            </div>
            <div class="table-wrap">
                <table class="data-table" id="availability-table">
                    <thead>
                        <tr>
                            <th scope="col">Ruangan</th>
                            <th scope="col">Kegiatan</th>
                            <th scope="col">Tanggal &amp; waktu</th>
                            <th scope="col">Status</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($roomSchedule as $slot)
                            <tr
                                data-availability-row
                                data-search="{{ \Illuminate\Support\Str::lower($slot['room'].' '.$slot['activity'].' '.$slot['start'].' '.$slot['end']) }}"
                                data-room="{{ $slot['room'] }}"
                                data-date="{{ $slot['date'] }}"
                                data-start="{{ $slot['start'] }}"
                                data-end="{{ $slot['end'] }}"
                                data-status="{{ $slot['status'] }}"
                            >
                                <td><strong>{{ $slot['room'] }}</strong></td>
                                <td>{{ $slot['activity'] }}</td>
                                <td>{{ $slot['date_label'] }} · {{ $slot['start'] }}–{{ $slot['end'] }}</td>
                                <td>
                                    <span class="status {{ $slot['status'] }}">{{ $slot['status_label'] }}</span>
                                </td>
                                <td>
                                    @if ($slot['status'] === 'pending')
                                        <button class="btn-quiet" type="button" data-select-request data-room="{{ $slot['room'] }}" data-date="{{ $slot['date'] }}" data-start="{{ $slot['start'] }}" data-end="{{ $slot['end'] }}">Pilih jadwal</button>
                                    @elseif ($slot['status'] === 'class')
                                        <span class="cell-secondary">Jadwal kelas</span>
                                    @else
                                        <span class="cell-secondary">Tidak tersedia</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        <tr data-availability-empty hidden>
                            <td colspan="5"><div class="empty-state"><i class="bi bi-calendar-x" aria-hidden="true"></i>Tidak ada jadwal pada filter ini.</div></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="notice-card" style="margin-top:16px">
                Kelas reguler dan ruangan yang sudah dipinjam tidak dapat diajukan pada waktu yang sama. Pengajuan yang menunggu persetujuan masih dapat masuk antrean.
            </div>
        </div>
    </section>
</section>

<section class="dashboard-view page-content-stack" data-dashboard-view="history" hidden aria-labelledby="history-page-title">
    <header class="page-heading">
        <div>
            <p class="page-eyebrow">Aktivitas akun</p>
            <h1 id="history-page-title">Riwayat pengajuan</h1>
            <p>Lihat kembali jadwal dan status permohonan yang sudah kamu kirim.</p>
        </div>
        <a class="btn-primary" href="#booking" data-view-link="booking"><i class="bi bi-plus-lg" aria-hidden="true"></i> Ajukan ruangan</a>
    </header>

    <section class="surface-card">
        <div class="surface-header">
            <div>
                <h2>Semua pengajuan</h2>
                <p>Gunakan pencarian dan filter untuk melihat permohonan tertentu.</p>
            </div>
            <form class="table-tools" data-filter-table="#student-history-table" data-result-count="#student-history-count">
                <label class="search-control">
                    <span class="visually-hidden">Cari riwayat</span>
                    <input class="control" type="search" placeholder="Cari kegiatan atau ruang..." data-filter-search>
                </label>
                <label>
                    <span class="visually-hidden">Filter status</span>
                    <select class="control-select" data-filter-status>
                        <option value="">Semua status</option>
                        <option value="pending">Menunggu</option>
                        <option value="approved">Disetujui</option>
                        <option value="rejected">Ditolak</option>
                        <option value="cancelled">Dibatalkan</option>
                    </select>
                </label>
            </form>
        </div>
        <div class="table-wrap">
            <table class="data-table" id="student-history-table">
                <thead>
                    <tr>
                        <th scope="col">Kegiatan</th>
                        <th scope="col">Ruangan &amp; jadwal</th>
                        <th scope="col">Peserta</th>
                        <th scope="col">Status</th>
                        <th scope="col">Detail</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($studentBookings as $booking)
                        <tr data-search="{{ \Illuminate\Support\Str::lower($booking['activity'].' '.$booking['room'].' '.$booking['date']) }}" data-status="{{ $booking['status'] }}" data-request-row data-room="{{ $booking['room'] }}" data-date="{{ $booking['date_iso'] }}" data-start="{{ $booking['start_time'] }}" data-end="{{ $booking['end_time'] }}">
                            <td><span class="cell-main"><strong>{{ $booking['activity'] }}</strong><small>Diajukan pada November 2026</small></span></td>
                            <td><span class="cell-main"><strong>{{ $booking['room'] }}</strong><small>{{ $booking['date'] }} · {{ $booking['time'] }} WIB</small></span></td>
                            <td>{{ $booking['participants'] }}</td>
                            <td><span class="status {{ $booking['status'] }}">{{ $booking['status_label'] }}</span></td>
                            <td>
                                <button
                                    class="btn-quiet"
                                    type="button"
                                    data-open-details
                                    data-title="{{ $booking['activity'] }}"
                                    data-details="Ruangan: {{ $booking['room'] }}|Jadwal: {{ $booking['date'] }}, {{ $booking['time'] }} WIB|Peserta: {{ $booking['participants'] }}|Status: {{ $booking['status_label'] }}@if ($booking['status'] === 'rejected')|Alasan penolakan: {{ $booking['rejection_reason'] }}@endif|{{ $booking['description'] }}"
                                >Detail</button>
                            </td>
                            <td>
                                @if ($booking['status'] === 'pending')
                                    <button class="btn-quiet" type="button" data-cancel-request>Batalkan</button>
                                @else
                                    <span class="cell-secondary">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    <tr data-filter-empty hidden>
                        <td colspan="6"><div class="empty-state"><i class="bi bi-inbox" aria-hidden="true"></i>Tidak ada pengajuan yang sesuai dengan filter.</div></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="table-footer">
            <p id="student-history-count">Menampilkan 3 pengajuan</p>
            <p>Halaman 1 dari 1</p>
        </div>
    </section>
</section>

<section class="dashboard-view page-content-stack" data-dashboard-view="notifications" hidden aria-labelledby="notifications-title">
    <header class="page-heading">
        <div>
            <p class="page-eyebrow">Pusat informasi</p>
            <h1 id="notifications-title">Notifikasi status</h1>
            <p>Pembaruan internal untuk pengajuan dan pembatalan milikmu.</p>
        </div>
        <a class="btn-secondary" href="#history" data-view-link="history"><i class="bi bi-clock-history" aria-hidden="true"></i> Riwayat pengajuan</a>
    </header>
    <section class="surface-card">
        <div class="surface-header">
            <div><h2>Pembaruan terbaru</h2><p>Informasi ini hanya menampilkan data akun sendiri.</p></div>
            <button class="btn-quiet" type="button" data-mark-all-read>Tandai semua dibaca</button>
        </div>
        <div class="surface-body">
            <div class="activity-list" id="student-notifications">
                <article class="activity-item" data-notification data-unread="true">
                    <span class="activity-icon" style="background:#fff7e9;color:#ae751e"><i class="bi bi-hourglass-split" aria-hidden="true"></i></span>
                    <span class="activity-copy"><strong>Pengajuan masuk antrean</strong><small>Workshop UX/UI Dasar · Ruang A-201 · 30 Nov 2026, 09.00–12.00</small></span>
                    <button class="btn-quiet" type="button" data-mark-read>Tandai dibaca</button>
                </article>
                <article class="activity-item" data-notification data-unread="true">
                    <span class="activity-icon" style="background:#eaf7ef;color:#318465"><i class="bi bi-check2-circle" aria-hidden="true"></i></span>
                    <span class="activity-copy"><strong>Pengajuan diterima</strong><small>Diskusi Proyek Akhir · Ruang A-102 · 27 Nov 2026</small></span>
                    <button class="btn-quiet" type="button" data-mark-read>Tandai dibaca</button>
                </article>
                <p class="empty-state" id="notifications-empty" hidden><i class="bi bi-bell-slash" aria-hidden="true"></i>Belum ada notifikasi.</p>
            </div>
        </div>
    </section>
</section>

<script>
    (() => {
        const form = document.querySelector('[data-local-booking-form]');
        const historyBody = document.querySelector('#student-history-table tbody');
        const availabilityBody = document.querySelector('#availability-table tbody');
        const notifications = document.getElementById('student-notifications');
        const notificationCount = document.querySelector('[data-notification-count]');
        const emptyAvailability = document.querySelector('[data-availability-empty]');
        let availabilityRows = [...document.querySelectorAll('[data-availability-row]')];

        const emitToast = (message) => {
            document.dispatchEvent(new CustomEvent('dashboard-toast', { detail: message }));
        };

        const updateAvailability = () => {
            const date = document.querySelector('[data-availability-date]').value;
            const room = document.querySelector('[data-availability-room]').value;
            const term = document.querySelector('[data-availability-search]').value.trim().toLocaleLowerCase();
            let visible = 0;

            availabilityRows.forEach((row) => {
                row.hidden = (date && row.dataset.date !== date)
                    || (room && row.dataset.room !== room)
                    || !row.dataset.search.includes(term);
                visible += Number(!row.hidden);
            });

            emptyAvailability.hidden = visible !== 0;
        };

        const setNotificationEmptyState = () => {
            document.getElementById('notifications-empty').hidden = notifications.querySelectorAll('[data-notification]').length !== 0;
        };

        const addNotification = (title, details) => {
            const item = document.createElement('article');
            item.className = 'activity-item';
            item.dataset.notification = '';
            item.dataset.unread = 'true';
            const icon = document.createElement('span');
            icon.className = 'activity-icon';
            const iconElement = document.createElement('i');
            iconElement.className = 'bi bi-bell';
            iconElement.setAttribute('aria-hidden', 'true');
            icon.append(iconElement);
            const copy = document.createElement('span');
            copy.className = 'activity-copy';
            const heading = document.createElement('strong');
            heading.textContent = title;
            const description = document.createElement('small');
            description.textContent = details;
            copy.append(heading, description);
            const readButton = document.createElement('button');
            readButton.className = 'btn-quiet';
            readButton.type = 'button';
            readButton.dataset.markRead = '';
            readButton.textContent = 'Tandai dibaca';
            item.append(icon, copy, readButton);
            notifications.prepend(item);
            notificationCount.textContent = String(Number(notificationCount.textContent) + 1);
            setNotificationEmptyState();
        };

        const makeAvailabilityRow = (room, date, start, end) => {
            const row = document.createElement('tr');
            row.dataset.availabilityRow = '';
            row.dataset.search = `${room} ${start} ${end}`.toLocaleLowerCase();
            row.dataset.room = room;
            row.dataset.date = date;
            row.dataset.start = start;
            row.dataset.end = end;
            row.dataset.status = 'pending';
            const roomCell = document.createElement('td');
            roomCell.textContent = room;
            const scheduleCell = document.createElement('td');
            const dateLabel = new Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })
                .format(new Date(`${date}T00:00:00`));
            scheduleCell.textContent = `${dateLabel} · ${start}–${end}`;
            const statusCell = document.createElement('td');
            const status = document.createElement('span');
            status.className = 'status pending';
            status.textContent = 'Pengajuan';
            statusCell.append(status);
            const actionCell = document.createElement('td');
            const pickButton = document.createElement('button');
            pickButton.className = 'btn-quiet';
            pickButton.type = 'button';
            pickButton.textContent = 'Jadwal dipilih';
            pickButton.disabled = true;
            actionCell.append(pickButton);
            row.append(roomCell, scheduleCell, statusCell, actionCell);
            availabilityBody.insertBefore(row, emptyAvailability);
            availabilityRows.push(row);
            updateAvailability();
            return row;
        };

        document.querySelectorAll('[data-availability-date], [data-availability-room], [data-availability-search]')
            .forEach((input) => input.addEventListener(input.type === 'search' ? 'input' : 'change', updateAvailability));
        updateAvailability();

        document.querySelectorAll('[data-select-request]').forEach((button) => {
            button.addEventListener('click', () => {
                form.elements.room.value = button.dataset.room;
                form.elements.start_date.value = button.dataset.date;
                form.elements.start_time.value = button.dataset.start;
                form.elements.end_time.value = button.dataset.end;
                document.querySelector('.dashboard-menu a[href="#booking"]').click();
                document.getElementById('activity-name').focus();
            });
        });

        document.querySelectorAll('[data-select-room]').forEach((button) => {
            button.addEventListener('click', () => {
                form.elements.room.value = button.dataset.selectRoom;
                document.querySelector('.dashboard-menu a[href="#booking"]').click();
                document.getElementById('activity-name').focus();
            });
        });

        const startTimeInput = form.elements.start_time;
        const endTimeInput = form.elements.end_time;
        const validateTimeOrder = () => {
            const hasBothTimes = startTimeInput.value && endTimeInput.value;
            endTimeInput.setCustomValidity(
                hasBothTimes && endTimeInput.value <= startTimeInput.value
                    ? 'Waktu selesai harus setelah waktu mulai.'
                    : '',
            );
        };

        [startTimeInput, endTimeInput].forEach((input) => {
            input.addEventListener('input', validateTimeOrder);
            input.addEventListener('change', validateTimeOrder);
        });

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            const date = form.elements.start_date.value;
            const startTime = form.elements.start_time.value;
            const endTime = form.elements.end_time.value;
            const room = form.elements.room.value;
            validateTimeOrder();
            if (!form.reportValidity()) {
                return;
            }

            const blockedOverlap = availabilityRows.find((row) => ['approved', 'class'].includes(row.dataset.status)
                && row.dataset.room === room
                && row.dataset.date === date
                && startTime < row.dataset.end
                && endTime > row.dataset.start);
            if (blockedOverlap) {
                emitToast(blockedOverlap.dataset.status === 'class'
                    ? 'Jadwal bertabrakan dengan kelas reguler. Pilih jadwal lain.'
                    : 'Jadwal bertabrakan dengan ruangan yang sudah dipinjam. Pilih jadwal lain.');
                return;
            }

            const values = new FormData(form);
            const activity = String(values.get('activity_name')).trim();
            const participants = `${values.get('participant_count')} peserta`;
            const dateLabel = new Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })
                .format(new Date(`${date}T00:00:00`));
            const timeLabel = `${startTime.replace(':', '.')}–${endTime.replace(':', '.')}`;
            const row = document.createElement('tr');
            row.dataset.search = `${activity} ${room} ${dateLabel}`.toLocaleLowerCase();
            row.dataset.status = 'pending';
            row.dataset.requestRow = '';
            row.dataset.room = room;
            row.dataset.date = date;
            row.dataset.start = startTime;
            row.dataset.end = endTime;
            const activityCell = document.createElement('td');
            const activityContent = document.createElement('span');
            activityContent.className = 'cell-main';
            const activityName = document.createElement('strong');
            activityName.textContent = activity;
            const submitted = document.createElement('small');
            submitted.textContent = 'Baru saja diajukan';
            activityContent.append(activityName, submitted);
            activityCell.append(activityContent);
            const scheduleCell = document.createElement('td');
            const scheduleContent = document.createElement('span');
            scheduleContent.className = 'cell-main';
            const roomName = document.createElement('strong');
            roomName.textContent = room;
            const schedule = document.createElement('small');
            schedule.textContent = `${dateLabel} · ${timeLabel} WIB`;
            scheduleContent.append(roomName, schedule);
            scheduleCell.append(scheduleContent);
            const participantsCell = document.createElement('td');
            participantsCell.textContent = participants;
            const statusCell = document.createElement('td');
            const status = document.createElement('span');
            status.className = 'status pending';
            status.textContent = 'Pengajuan';
            statusCell.append(status);
            const detailCell = document.createElement('td');
            detailCell.textContent = '—';
            const actionCell = document.createElement('td');
            const cancelButton = document.createElement('button');
            cancelButton.className = 'btn-quiet';
            cancelButton.type = 'button';
            cancelButton.dataset.cancelRequest = '';
            cancelButton.textContent = 'Batalkan';
            actionCell.append(cancelButton);
            row.append(activityCell, scheduleCell, participantsCell, statusCell, detailCell, actionCell);
            historyBody.insertBefore(row, historyBody.querySelector('[data-filter-empty]'));
            makeAvailabilityRow(room, date, startTime, endTime);
            document.querySelector('[data-student-total]').textContent = String(Number(document.querySelector('[data-student-total]').textContent) + 1);
            document.querySelector('[data-student-pending]').textContent = String(Number(document.querySelector('[data-student-pending]').textContent) + 1);
            addNotification('Pengajuan masuk antrean', `${activity} · ${room} · ${dateLabel}, ${timeLabel}`);
            form.reset();
            emitToast('Pengajuan ditambahkan ke antrean.');
            document.querySelector('.dashboard-menu a[href="#history"]').click();
        });

        historyBody.addEventListener('click', (event) => {
            const button = event.target.closest('[data-cancel-request]');
            const row = button?.closest('[data-request-row]');
            if (!row || row.dataset.status !== 'pending') {
                return;
            }

            row.dataset.status = 'cancelled';
            row.querySelector('.status').className = 'status cancelled';
            row.querySelector('.status').textContent = 'Dibatalkan';
            button.remove();
            document.querySelector('[data-student-pending]').textContent = String(Math.max(0, Number(document.querySelector('[data-student-pending]').textContent) - 1));
            const matchingSlot = availabilityRows.find((slot) => slot.dataset.room === row.dataset.room
                && slot.dataset.date === row.dataset.date
                && slot.dataset.start === row.dataset.start
                && slot.dataset.end === row.dataset.end
                && slot.dataset.status === 'pending');
            if (matchingSlot) {
                matchingSlot.dataset.status = 'cancelled';
                matchingSlot.querySelector('.status').className = 'status cancelled';
                matchingSlot.querySelector('.status').textContent = 'Dibatalkan';
                matchingSlot.querySelector('button')?.remove();
                matchingSlot.cells[3].textContent = '—';
            }
            addNotification('Pengajuan dibatalkan', row.querySelector('.cell-main strong').textContent);
            emitToast('Pengajuan dibatalkan.');
        });

        notifications.addEventListener('click', (event) => {
            const button = event.target.closest('[data-mark-read]');
            const item = button?.closest('[data-notification]');
            if (!item || item.dataset.unread !== 'true') {
                return;
            }

            item.dataset.unread = 'false';
            button.remove();
            notificationCount.textContent = String(Math.max(0, Number(notificationCount.textContent) - 1));
        });

        document.querySelector('[data-mark-all-read]').addEventListener('click', () => {
            notifications.querySelectorAll('[data-notification][data-unread="true"]').forEach((item) => {
                item.dataset.unread = 'false';
                item.querySelector('[data-mark-read]')?.remove();
            });
            notificationCount.textContent = '0';
        });
    })();
</script>

@endsection
