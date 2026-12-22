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
    $studentName = $user->name;
    $studentBookings = $dashboardBookings;
    $studentBookingCount = count($studentBookings);
    $studentPendingCount = count(array_filter($studentBookings, fn ($booking) => $booking['status'] === 'pending'));
    $studentApprovedCount = count(array_filter($studentBookings, fn ($booking) => $booking['status'] === 'approved'));

    $roomCatalog = $rooms->map(fn ($room) => [
        'name' => $room->name,
        'building' => $room->location === 'kampus_a' ? 'Gedung Kampus A' : 'Gedung Kampus B',
        'capacity' => $room->capacity.' orang',
        'facilities' => 'Fasilitas ruang kampus',
    ])->all();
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
            <strong class="stat-card-value" data-student-total>{{ $studentBookingCount }}</strong>
            <span class="stat-card-footnote">Semua pengajuan tercatat</span>
        </article>
        <article class="stat-card">
            <div class="stat-card-top">
                <span class="stat-card-label">Menunggu persetujuan</span>
                <span class="stat-card-icon" style="--tint:#fff7e9;--tone:#ae751e"><i class="bi bi-hourglass-split" aria-hidden="true"></i></span>
            </div>
            <strong class="stat-card-value" data-student-pending>{{ $studentPendingCount }}</strong>
            <span class="stat-card-footnote">Sedang menunggu tinjauan admin</span>
        </article>
        <article class="stat-card">
            <div class="stat-card-top">
                <span class="stat-card-label">Disetujui</span>
                <span class="stat-card-icon" style="--tint:#eaf7ef;--tone:#318465"><i class="bi bi-check2" aria-hidden="true"></i></span>
            </div>
            <strong class="stat-card-value" data-student-approved>{{ $studentApprovedCount }}</strong>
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
            <div class="table-footer"><p>{{ $studentBookingCount }} pengajuan</p></div>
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

    <form class="surface-card" method="POST" action="{{ route('mahasiswa.peminjaman.store') }}" enctype="multipart/form-data" data-booking-form>
        @csrf
        <input type="hidden" name="end_date" value="{{ old('end_date', old('start_date')) }}">
        <div class="surface-header">
            <div>
                <h2>Informasi kegiatan</h2>
                <p>Kolom bertanda * perlu dilengkapi pada formulir pengajuan.</p>
            </div>
            <span class="table-count">Langkah 1 dari 1</span>
        </div>
        @if ($errors->any())
            <div class="notice-card" role="alert" data-booking-errors>
                <strong>Pengajuan belum dapat dikirim.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="surface-body page-content-stack">
            <div class="field-grid">
                <div class="field field-full">
                    <label for="activity-name">Nama kegiatan *</label>
                    <input class="control" id="activity-name" name="activity_name" type="text" placeholder="Masukkan nama kegiatan" value="{{ old('activity_name') }}" required maxlength="120">
                </div>
                <div class="field">
                    <label for="activity-room">Pilihan ruangan *</label>
                    <select class="control-select" id="activity-room" name="room_id" required>
                        <option value="">Pilih ruangan</option>
                        @foreach ($rooms as $room)
                            <option value="{{ $room->id }}" data-room-name="{{ $room->name }}" @selected(old('room_id') == $room->id)>{{ $room->name }} · {{ $room->capacity }} orang</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="participant-count">Jumlah peserta *</label>
                    <input class="control" id="participant-count" name="participant_count" type="number" min="1" max="300" placeholder="Masukkan jumlah peserta" value="{{ old('participant_count') }}" required>
                </div>
                <div class="field">
                    <label for="start-date">Tanggal mulai *</label>
                    <input class="control" id="start-date" name="start_date" type="date" value="{{ old('start_date') }}" required>
                </div>
                <div class="field">
                    <label for="start-time">Waktu mulai *</label>
                    <input class="control" id="start-time" name="start_time" type="time" value="{{ old('start_time') }}" required>
                </div>
                <div class="field">
                    <label for="end-time">Waktu selesai *</label>
                    <input class="control" id="end-time" name="end_time" type="time" value="{{ old('end_time') }}" required>
                </div>
                <div class="field field-full">
                    <label for="activity-description">Deskripsi kegiatan *</label>
                    <textarea class="control-textarea" id="activity-description" name="activity_description" placeholder="Jelaskan tujuan dan rangkaian kegiatan." required maxlength="2000">{{ old('activity_description') }}</textarea>
                </div>
                <div class="field field-full">
                    <label for="applicant-note">Catatan tambahan</label>
                    <textarea class="control-textarea" id="applicant-note" name="applicant_note" placeholder="Tambahkan kebutuhan atau informasi lain (opsional)." maxlength="1000">{{ old('applicant_note') }}</textarea>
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
            <p>Lihat fasilitas ruangan dan jadwal peminjaman yang tercatat.</p>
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
                            <span class="status cancelled">Jadwal belum tersedia</span>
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
                <h2>Jadwal penggunaan ruangan</h2>
                <p>Periksa jadwal penggunaan ruangan berdasarkan hari dan ruang.</p>
            </div>
        </div>
        <div class="surface-body">
            <div class="field-grid" style="margin-bottom:20px">
                <div class="field">
                    <label for="availability-day">Hari</label>
                    <select class="control-select" id="availability-day" data-availability-day>
                        <option value="">Semua hari</option>
                        <option value="Senin">Senin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu">Rabu</option>
                        <option value="Kamis">Kamis</option>
                        <option value="Jumat">Jumat</option>
                        <option value="Sabtu">Sabtu</option>
                    </select>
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
                            <th scope="col">Kelas &amp; mata kuliah</th>
                            <th scope="col">Hari</th>
                            <th scope="col">Waktu</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody data-availability-body>
                        <tr data-availability-empty hidden>
                            <td colspan="5"><div class="empty-state"><i class="bi bi-calendar-x" aria-hidden="true"></i>Belum ada jadwal yang tersedia.</div></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="notice-card" style="margin-top:16px">
                Jadwal penggunaan ruangan akan ditampilkan di sini setelah tersedia.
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

    @if (session('success'))
        <div class="notice-card" role="status">{{ session('success') }}</div>
    @endif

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
                            <td><span class="cell-main"><strong>{{ $booking['activity'] }}</strong><small>Diajukan pada {{ \Illuminate\Support\Carbon::parse($booking['submitted_at'])->locale('id')->translatedFormat('d M Y') }}</small></span></td>
                            <td><span class="cell-main"><strong>{{ $booking['room'] }}</strong><small>{{ $booking['date'] }} · {{ $booking['time'] }} WIB</small></span></td>
                            <td>{{ $booking['participants'] }}</td>
                            <td><span class="status {{ $booking['status'] }}">{{ $booking['status_label'] }}</span></td>
                            <td>
                                <a class="btn-quiet" href="{{ route('mahasiswa.peminjaman.show', $booking['id']) }}">Detail</a>
                            </td>
                            <td>
                                @if ($booking['status'] === 'pending')
                                    <form method="POST" action="{{ route('mahasiswa.peminjaman.destroy', $booking['id']) }}" style="display:inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn-quiet" type="submit">Batalkan</button>
                                    </form>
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
            <p id="student-history-count">Menampilkan {{ $studentBookingCount }} pengajuan</p>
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
        const form = document.querySelector('[data-booking-form]');
        const notifications = document.getElementById('student-notifications');
        const notificationCount = document.querySelector('[data-notification-count]');
        const emptyAvailability = document.querySelector('[data-availability-empty]');
        const availabilityRoom = document.querySelector('[data-availability-room]');

        const updateAvailability = () => {
            const day = document.querySelector('[data-availability-day]').value;
            const room = availabilityRoom.value;
            const term = document.querySelector('[data-availability-search]').value.trim().toLocaleLowerCase();
            let visible = 0;

            document.querySelectorAll('[data-availability-row]').forEach((row) => {
                row.hidden = (day && row.dataset.day !== day)
                    || (room && row.dataset.room !== room)
                    || !row.dataset.search.includes(term);
                visible += Number(!row.hidden);
            });

            emptyAvailability.hidden = visible !== 0;
        };

        document.querySelectorAll('[data-availability-day], [data-availability-room], [data-availability-search]')
            .forEach((input) => input.addEventListener(input.type === 'search' ? 'input' : 'change', updateAvailability));
        updateAvailability();

        const setRoomSelection = (roomName) => {
            const option = [...form.elements.room_id.options].find((item) => item.dataset.roomName === roomName);
            form.elements.room_id.value = option?.value || '';
        };
        const syncEndDate = () => {
            form.elements.end_date.value = form.elements.start_date.value;
        };

        form.elements.start_date.addEventListener('change', syncEndDate);
        syncEndDate();

        document.querySelectorAll('[data-select-room]').forEach((button) => {
            button.addEventListener('click', () => {
                setRoomSelection(button.dataset.selectRoom);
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
