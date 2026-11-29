@extends('layouts.dashboard')

@section('sidebar-menu')
    <a href="#overview" class="is-active" aria-current="page">
        <i class="bi bi-grid" aria-hidden="true"></i>
        <span>Ringkasan</span>
    </a>
    <a href="#approvals">
        <i class="bi bi-inbox" aria-hidden="true"></i>
        <span>Persetujuan pengajuan</span>
        <span class="menu-count" data-pending-menu>3</span>
    </a>
    <a href="#schedule">
        <i class="bi bi-calendar-week" aria-hidden="true"></i>
        <span>Jadwal ruangan</span>
    </a>
    <a href="#audit">
        <i class="bi bi-clock-history" aria-hidden="true"></i>
        <span>Riwayat aktivitas</span>
    </a>
@endsection

@section('content')
@php
    $reviewQueue = [
        [
            'student' => 'Aditya Pratama',
            'nim' => '2023010101',
            'department' => 'Informatika',
            'activity' => 'Workshop UX/UI Dasar',
            'room' => 'Ruang A-201',
            'date' => '30 Nov 2026',
            'time' => '09.00–12.00',
            'participants' => '30 orang',
            'status' => 'pending',
            'document' => 'surat-workshop-ux.pdf',
            'date_iso' => '2026-11-30',
            'start_time' => '09:00',
            'end_time' => '12:00',
            'submitted_at' => '2026-11-27T08:15:00',
        ],
        [
            'student' => 'Nadia Putri',
            'nim' => '2023010128',
            'department' => 'Sistem Informasi',
            'activity' => 'Rapat Himpunan Mahasiswa',
            'room' => 'Ruang B-301',
            'date' => '01 Des 2026',
            'time' => '13.00–15.00',
            'participants' => '25 orang',
            'status' => 'pending',
            'document' => 'proposal-rapat-hima.pdf',
            'date_iso' => '2026-11-30',
            'start_time' => '09:00',
            'end_time' => '12:00',
            'submitted_at' => '2026-11-27T08:28:00',
        ],
        [
            'student' => 'Rizky Maulana',
            'nim' => '2023010250',
            'department' => 'Manajemen Rekayasa',
            'activity' => 'Diskusi Proyek Akhir',
            'room' => 'Ruang A-102',
            'date' => '02 Des 2026',
            'time' => '10.00–12.00',
            'participants' => '8 orang',
            'status' => 'pending',
            'document' => 'surat-kegiatan.pdf',
            'date_iso' => '2026-12-01',
            'start_time' => '13:00',
            'end_time' => '15:00',
            'submitted_at' => '2026-11-27T08:44:00',
        ],
    ];
@endphp

<section class="dashboard-view page-content-stack" data-dashboard-view="overview" aria-labelledby="admin-dashboard-title">
    <header class="page-heading">
        <div>
            <p class="page-eyebrow">Area administrator</p>
            <h1 id="admin-dashboard-title">Pusat peminjaman ruang</h1>
            <p>Kelola pengajuan, jadwal kegiatan, dan informasi fasilitas kampus.</p>
        </div>
        <a class="btn-primary" href="#approvals" data-view-link="approvals">
            <i class="bi bi-inbox" aria-hidden="true"></i>
            Tinjau pengajuan
        </a>
    </header>

    <div class="stats-grid" aria-label="Ringkasan administrator">
        <article class="stat-card">
            <div class="stat-card-top">
                <span class="stat-card-label">Menunggu persetujuan</span>
                <span class="stat-card-icon" style="--tint:#fff7e9;--tone:#ae751e"><i class="bi bi-hourglass-split" aria-hidden="true"></i></span>
            </div>
            <strong class="stat-card-value" data-stat-pending>3</strong>
            <span class="stat-card-footnote">Pengajuan baru yang perlu ditinjau</span>
        </article>
        <article class="stat-card">
            <div class="stat-card-top">
                <span class="stat-card-label">Perlu pemeriksaan dokumen</span>
                <span class="stat-card-icon" style="--tint:#edf4ff;--tone:#4774aa"><i class="bi bi-arrow-repeat" aria-hidden="true"></i></span>
            </div>
            <strong class="stat-card-value">2</strong>
            <span class="stat-card-footnote">Periksa jadwal dan dokumen pendukung</span>
        </article>
        <article class="stat-card">
            <div class="stat-card-top">
                <span class="stat-card-label">Disetujui bulan ini</span>
                <span class="stat-card-icon" style="--tint:#eaf7ef;--tone:#318465"><i class="bi bi-check2-circle" aria-hidden="true"></i></span>
            </div>
            <strong class="stat-card-value">8</strong>
            <span class="stat-card-footnote">Jumlah pengajuan yang disetujui bulan ini</span>
        </article>
    </div>

    <div class="split-grid">
        <section class="surface-card">
            <div class="surface-header">
                <div>
                    <h2>Antrean yang perlu ditinjau</h2>
                    <p>Periksa kelengkapan dokumen dan informasi jadwal pengajuan.</p>
                </div>
                <a class="btn-secondary" href="#approvals" data-view-link="approvals">Buka antrean</a>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col">Peminjam</th>
                            <th scope="col">Kegiatan</th>
                            <th scope="col">Jadwal</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (array_slice($reviewQueue, 0, 3) as $item)
                            <tr>
                                <td><span class="cell-main"><strong>{{ $item['student'] }}</strong><small>{{ $item['nim'] }} · {{ $item['department'] }}</small></span></td>
                                <td><span class="cell-main"><strong>{{ $item['activity'] }}</strong><small>{{ $item['room'] }} · {{ $item['participants'] }}</small></span></td>
                                <td><span class="cell-main"><strong>{{ $item['date'] }}</strong><small>{{ $item['time'] }} WIB</small></span></td>
                                <td><span class="status {{ $item['status'] }}">{{ $item['status'] === 'pending' ? 'Menunggu' : 'Verifikasi' }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="table-footer"><p>3 antrean</p></div>
        </section>

        <section class="surface-card">
            <div class="surface-header">
                <div>
                    <h2>Aktivitas terbaru</h2>
                    <p>Perubahan status pengajuan terbaru.</p>
                </div>
                <a class="btn-secondary" href="#audit" data-view-link="audit">Lihat aktivitas</a>
            </div>
            <div class="surface-body">
                <div class="activity-list">
                    <div class="activity-item">
                        <span class="activity-icon" style="background:#eaf7ef;color:#318465"><i class="bi bi-check2" aria-hidden="true"></i></span>
                        <span class="activity-copy"><strong>Pengajuan disetujui</strong><small>Diskusi Proyek Akhir · Ruang A-102</small></span>
                        <span class="cell-secondary">09.42</span>
                    </div>
                    <div class="activity-item">
                        <span class="activity-icon" style="background:#fff7e9;color:#ae751e"><i class="bi bi-file-earmark-plus" aria-hidden="true"></i></span>
                        <span class="activity-copy"><strong>Pengajuan baru diterima</strong><small>Rapat Himpunan Mahasiswa · Ruang B-301</small></span>
                        <span class="cell-secondary">08.16</span>
                    </div>
                    <div class="activity-item">
                        <span class="activity-icon"><i class="bi bi-pencil-square" aria-hidden="true"></i></span>
                        <span class="activity-copy"><strong>Riwayat status tercatat</strong><small>Perubahan pengajuan dan audit trail</small></span>
                        <span class="cell-secondary">Kemarin</span>
                    </div>
                </div>
            </div>
        </section>
    </div>
</section>

<section class="dashboard-view page-content-stack" data-dashboard-view="approvals" hidden aria-labelledby="approvals-title">
    <header class="page-heading">
        <div>
            <p class="page-eyebrow">Verifikasi permohonan</p>
            <h1 id="approvals-title">Persetujuan pengajuan</h1>
            <p>Tinjau dokumen dan jadwal menurut waktu masuk pada ruang dan slot yang sama.</p>
        </div>
        <a class="btn-secondary" href="#overview" data-view-link="overview"><i class="bi bi-arrow-left" aria-hidden="true"></i> Ringkasan</a>
    </header>

    <div class="stats-grid" aria-label="Ringkasan antrean persetujuan">
        <article class="stat-card">
            <div class="stat-card-top"><span class="stat-card-label">Menunggu tinjauan</span><span class="stat-card-icon" style="--tint:#fff7e9;--tone:#ae751e"><i class="bi bi-hourglass-split" aria-hidden="true"></i></span></div>
            <strong class="stat-card-value" data-approval-pending>3</strong>
            <span class="stat-card-footnote">Periksa berdasarkan waktu masuk per ruang dan jadwal.</span>
        </article>
        <article class="stat-card">
            <div class="stat-card-top"><span class="stat-card-label">Sedang diverifikasi</span><span class="stat-card-icon" style="--tint:#edf4ff;--tone:#4774aa"><i class="bi bi-search" aria-hidden="true"></i></span></div>
            <strong class="stat-card-value">1</strong>
            <span class="stat-card-footnote">Pastikan jadwal dan dokumen sesuai.</span>
        </article>
        <article class="stat-card">
            <div class="stat-card-top"><span class="stat-card-label">Catatan pemeriksaan</span><span class="stat-card-icon" style="--tint:#fff1f1;--tone:#bd2634"><i class="bi bi-info-circle" aria-hidden="true"></i></span></div>
            <strong class="stat-card-value">2</strong>
            <span class="stat-card-footnote">Pastikan jadwal dan dokumen sesuai.</span>
        </article>
    </div>

    <section class="surface-card">
        <div class="surface-header">
            <div>
                <h2>Antrean masuk</h2>
                <p>Dokumen, informasi kegiatan, dan keputusan untuk tiap permohonan.</p>
            </div>
            <form class="table-tools" data-filter-table="#approval-table" data-result-count="#approval-result-count">
                <label class="search-control">
                    <span class="visually-hidden">Cari pengajuan</span>
                    <input class="control" type="search" placeholder="Cari nama, kegiatan, atau ruang..." data-filter-search>
                </label>
                <label>
                    <span class="visually-hidden">Filter status pengajuan</span>
                    <select class="control-select" data-filter-status>
                        <option value="">Semua status</option>
                        <option value="pending">Menunggu</option>
                        <option value="approved">Disetujui</option>
                        <option value="rejected">Ditolak</option>
                    </select>
                </label>
            </form>
        </div>

        <div class="table-wrap">
            <table class="data-table" id="approval-table">
                <thead>
                    <tr>
                        <th scope="col">Peminjam &amp; kegiatan</th>
                        <th scope="col">Ruangan &amp; jadwal</th>
                        <th scope="col">Dokumen</th>
                        <th scope="col">Status</th>
                        <th scope="col">Keputusan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reviewQueue as $index => $item)
                        <tr
                            data-search="{{ \Illuminate\Support\Str::lower($item['student'].' '.$item['activity'].' '.$item['room'].' '.$item['nim']) }}"
                            data-status="{{ $item['status'] }}"
                            data-request-row
                            data-request-id="{{ $index + 1 }}"
                            data-room="{{ $item['room'] }}"
                            data-date="{{ $item['date_iso'] }}"
                            data-start="{{ $item['start_time'] }}"
                            data-end="{{ $item['end_time'] }}"
                            data-submitted-at="{{ $item['submitted_at'] }}"
                        >
                            <td>
                                <span class="cell-main">
                                    <strong>{{ $item['student'] }}</strong>
                                    <small>{{ $item['nim'] }} · {{ $item['department'] }}</small>
                                    <small>{{ $item['activity'] }} · {{ $item['participants'] }}</small>
                                    <small>Masuk {{ \Illuminate\Support\Carbon::parse($item['submitted_at'])->format('d M Y · H.i') }}</small>
                                </span>
                            </td>
                            <td><span class="cell-main"><strong>{{ $item['room'] }}</strong><small>{{ $item['date'] }} · {{ $item['time'] }} WIB</small></span></td>
                            <td>
                                <button
                                    class="btn-quiet"
                                    type="button"
                                    data-open-details
                                    data-title="Dokumen pendukung"
                                    data-details="{{ $item['document'] }}|Dokumen pendukung: {{ $item['document'] }}|Nama kegiatan: {{ $item['activity'] }}|Pemohon: {{ $item['student'] }} · {{ $item['nim'] }}"
                                ><i class="bi bi-file-earmark-text" aria-hidden="true"></i> {{ $item['document'] }}</button>
                            </td>
                            <td>
                                <span class="status {{ $item['status'] }}">{{ $item['status'] === 'pending' ? 'Pengajuan' : ($item['status'] === 'approved' ? 'Diterima' : 'Ditolak') }}</span>
                                <small class="cell-secondary" data-rejection-reason></small>
                            </td>
                            <td>
                                @if ($item['status'] === 'pending')
                                    <div class="toolbar">
                                        <button class="btn-success" type="button" data-local-action="approved">
                                            <i class="bi bi-check-lg" aria-hidden="true"></i> Setujui
                                        </button>
                                        <button class="btn-danger" type="button" data-local-action="rejected">
                                            <i class="bi bi-x-lg" aria-hidden="true"></i> Tolak
                                        </button>
                                    </div>
                                @else
                                    <span class="cell-secondary">Keputusan sudah dicatat</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    <tr data-filter-empty hidden>
                        <td colspan="5"><div class="empty-state"><i class="bi bi-inbox" aria-hidden="true"></i>Tidak ada pengajuan yang cocok dengan filter.</div></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="table-footer">
            <p id="approval-result-count">Menampilkan 3 pengajuan</p>
            <p>Halaman 1 dari 1</p>
        </div>
    </section>
</section>

<section class="dashboard-view page-content-stack" data-dashboard-view="schedule" hidden aria-labelledby="schedule-title">
    <header class="page-heading">
        <div>
            <p class="page-eyebrow">Perencanaan kampus</p>
            <h1 id="schedule-title">Jadwal peminjaman ruangan</h1>
            <p>Agenda penggunaan ruangan selama satu minggu.</p>
        </div>
        <span class="btn-secondary"><i class="bi bi-calendar3" aria-hidden="true"></i> November 2026</span>
    </header>

    <section class="surface-card">
        <div class="surface-header">
            <div><h2>Senin, 30 November – Minggu, 6 Desember</h2><p>Kegiatan terjadwal minggu ini.</p></div>
            <span class="status pending">3 pengajuan dalam antrean</span>
        </div>
        <div class="surface-body">
            <div class="calendar-grid" role="grid" aria-label="Kalender jadwal ruangan">
                @foreach ([
                    ['day' => 'Sen', 'date' => '30', 'event' => '2 pengajuan antrean', 'room' => 'A-201'],
                    ['day' => 'Sel', 'date' => '1', 'event' => 'Diskusi Proyek Akhir', 'room' => 'B-301'],
                    ['day' => 'Rab', 'date' => '2', 'event' => null, 'room' => null],
                    ['day' => 'Kam', 'date' => '3', 'event' => null, 'room' => null],
                    ['day' => 'Jum', 'date' => '4', 'event' => 'Pelatihan panitia', 'room' => 'C-202'],
                    ['day' => 'Sab', 'date' => '5', 'event' => null, 'room' => null],
                    ['day' => 'Min', 'date' => '6', 'event' => null, 'room' => null],
                ] as $day)
                    <div class="calendar-cell {{ $loop->first ? 'is-today' : '' }}" role="gridcell" aria-label="{{ $day['day'] }} {{ $day['date'] }} Desember">
                        <span>{{ $day['day'] }} · {{ $day['date'] }}</span>
                        @if ($day['event'])
                            <span class="calendar-event">{{ $day['event'] }} · {{ $day['room'] }}</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="surface-card">
        <div class="surface-header">
            <div><h2>Agenda minggu ini</h2><p>Gunakan informasi ini sebagai gambaran perencanaan jadwal.</p></div>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th scope="col">Hari &amp; tanggal</th><th scope="col">Kegiatan</th><th scope="col">Ruangan</th><th scope="col">Waktu</th><th scope="col">Status</th></tr></thead>
                <tbody>
                    <tr><td>Senin · 30 Nov</td><td>Workshop UX/UI Dasar</td><td>Ruang A-201</td><td>09.00–12.00</td><td><span class="status pending">Pengajuan</span></td></tr>
                    <tr><td>Senin · 30 Nov</td><td>Rapat Himpunan Mahasiswa</td><td>Ruang A-201</td><td>09.00–12.00</td><td><span class="status pending">Pengajuan</span></td></tr>
                    <tr><td>Selasa · 1 Des</td><td>Diskusi Proyek Akhir</td><td>Ruang B-301</td><td>13.00–15.00</td><td><span class="status pending">Pengajuan</span></td></tr>
                </tbody>
            </table>
        </div>
    </section>
</section>

<section class="dashboard-view page-content-stack" data-dashboard-view="audit" hidden aria-labelledby="audit-title">
    <header class="page-heading">
        <div>
            <p class="page-eyebrow">Transparansi administrasi</p>
            <h1 id="audit-title">Riwayat aktivitas</h1>
            <p>Catatan perubahan status, termasuk aktor, waktu, dan status sebelum/sesudah.</p>
        </div>
    </header>

    <section class="surface-card">
        <div class="surface-header">
            <div><h2>Audit trail status</h2><p>Perubahan status pengajuan beserta alasan dan waktu tindakan.</p></div>
            <label class="search-control">
                <span class="visually-hidden">Cari aktivitas</span>
                <input class="control" id="audit-search" type="search" placeholder="Cari tindakan atau pengguna...">
            </label>
        </div>
        <div class="surface-body">
            <div class="activity-list" id="audit-list">
                @foreach ([
                    ['icon' => 'bi-check2-circle', 'action' => 'Status diperbarui', 'target' => 'Workshop Literasi Digital · Pengajuan → Diterima', 'user' => 'Administrator', 'time' => '29 Nov 2026 · 09.42'],
                    ['icon' => 'bi-file-earmark-plus', 'action' => 'Status awal dicatat', 'target' => 'Rapat Himpunan Mahasiswa · — → Pengajuan', 'user' => 'Sistem', 'time' => '29 Nov 2026 · 08.16'],
                    ['icon' => 'bi-x-circle', 'action' => 'Status diperbarui', 'target' => 'Kegiatan luar jadwal · Pengajuan → Ditolak (dokumen tidak sesuai)', 'user' => 'Administrator', 'time' => '28 Nov 2026 · 11.10'],
                ] as $activity)
                    <article
                        class="activity-item"
                        data-audit-row
                        data-audit-search="{{ \Illuminate\Support\Str::lower($activity['action'].' '.$activity['target'].' '.$activity['user']) }}"
                    >
                        <span class="activity-icon"><i class="bi {{ $activity['icon'] }}" aria-hidden="true"></i></span>
                        <span class="activity-copy"><strong>{{ $activity['action'] }}</strong><small>{{ $activity['target'] }} · oleh {{ $activity['user'] }}</small></span>
                        <span class="cell-secondary">{{ $activity['time'] }}</span>
                    </article>
                @endforeach
                <p class="empty-state" id="audit-empty" hidden><i class="bi bi-search" aria-hidden="true"></i>Tidak ada aktivitas yang cocok.</p>
            </div>
        </div>
    </section>
</section>

<dialog class="dialog" id="rejection-dialog" aria-labelledby="rejection-title">
    <form id="rejection-form">
        <div class="dialog-header">
            <h2 id="rejection-title">Tolak pengajuan</h2>
            <button class="dialog-close" type="button" data-close-rejection aria-label="Tutup"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
        </div>
        <div class="dialog-body page-content-stack">
            <p class="field-hint">Alasan penolakan wajib dicatat pada riwayat aktivitas.</p>
            <div class="field">
                <label for="rejection-reason">Alasan penolakan *</label>
                <textarea class="control-textarea" id="rejection-reason" name="reason" required maxlength="500" placeholder="Jelaskan alasan pengajuan ditolak."></textarea>
            </div>
        </div>
        <div class="dialog-footer">
            <button class="btn-secondary" type="button" data-close-rejection>Batal</button>
            <button class="btn-danger" type="submit">Tolak pengajuan</button>
        </div>
    </form>
</dialog>

<script>
    (() => {
        const requestRows = [...document.querySelectorAll('#approval-table tbody tr[data-request-row]')];
        const rejectionDialog = document.getElementById('rejection-dialog');
        const rejectionForm = document.getElementById('rejection-form');
        const auditList = document.getElementById('audit-list');
        let rejectingRow = null;

        const overlaps = (first, second) => first.dataset.room === second.dataset.room
            && first.dataset.date === second.dataset.date
            && first.dataset.start < second.dataset.end
            && first.dataset.end > second.dataset.start;

        const updateCounts = () => {
            const pending = requestRows.filter((row) => row.dataset.status === 'pending').length;
            document.querySelectorAll('[data-approval-pending], [data-stat-pending], [data-pending-menu]')
                .forEach((counter) => {
                    counter.textContent = String(pending);
                });
        };

        const updateFifo = () => {
            requestRows.forEach((row) => {
                if (row.dataset.status !== 'pending') {
                    return;
                }

                const earlierPending = requestRows.filter((candidate) => candidate !== row
                    && candidate.dataset.status === 'pending'
                    && candidate.dataset.submittedAt < row.dataset.submittedAt
                    && overlaps(candidate, row));
                const blocked = earlierPending.length > 0;
                row.querySelectorAll('[data-local-action]').forEach((button) => {
                    button.disabled = blocked;
                    button.title = blocked ? 'Tinjau pengajuan yang lebih dahulu pada ruang dan jadwal ini.' : '';
                });
            });
        };

        const updateAuditFilter = () => {
            const term = document.getElementById('audit-search').value.trim().toLocaleLowerCase();
            const rows = [...auditList.querySelectorAll('[data-audit-row]')];
            let visible = 0;
            rows.forEach((row) => {
                row.hidden = !row.dataset.auditSearch.includes(term);
                visible += Number(!row.hidden);
            });
            document.getElementById('audit-empty').hidden = visible !== 0;
        };

        const appendAudit = (row, oldStatus, newStatus, reason = '') => {
            const now = new Date();
            const timestamp = new Intl.DateTimeFormat('id-ID', {
                day: '2-digit',
                month: 'short',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
            }).format(now);
            const action = newStatus === 'approved' ? 'Pengajuan diterima' : 'Pengajuan ditolak';
            const labels = { pending: 'Pengajuan', approved: 'Diterima', rejected: 'Ditolak' };
            const target = `${row.cells[0].querySelector('.cell-main strong').textContent} · ${labels[oldStatus]} → ${labels[newStatus]}${reason ? ` · ${reason}` : ''}`;
            const entry = document.createElement('article');
            entry.className = 'activity-item';
            entry.dataset.auditRow = '';
            entry.dataset.auditSearch = `${action} ${target} Administrator`.toLocaleLowerCase();
            const icon = document.createElement('span');
            icon.className = 'activity-icon';
            const iconElement = document.createElement('i');
            iconElement.className = newStatus === 'approved' ? 'bi bi-check2-circle' : 'bi bi-x-circle';
            iconElement.setAttribute('aria-hidden', 'true');
            icon.append(iconElement);
            const copy = document.createElement('span');
            copy.className = 'activity-copy';
            const heading = document.createElement('strong');
            heading.textContent = action;
            const description = document.createElement('small');
            description.textContent = `${target} · oleh Administrator`;
            copy.append(heading, description);
            const time = document.createElement('span');
            time.className = 'cell-secondary';
            time.textContent = timestamp;
            entry.append(icon, copy, time);
            auditList.prepend(entry);
            updateAuditFilter();
        };

        const setStatus = (row, status, reason = '') => {
            const previousStatus = row.dataset.status;
            row.dataset.status = status;
            const statusBadge = row.querySelector('td:nth-child(4) .status');
            statusBadge.className = `status ${status}`;
            statusBadge.textContent = status === 'approved' ? 'Diterima' : 'Ditolak';
            row.querySelector('[data-rejection-reason]').textContent = reason ? `Alasan: ${reason}` : '';
            const actionCell = row.cells[4];
            actionCell.textContent = 'Keputusan dicatat';
            appendAudit(row, previousStatus, status, reason);
        };

        const finishDecision = (row, status, reason = '') => {
            setStatus(row, status, reason);
            if (status === 'approved') {
                requestRows.forEach((candidate) => {
                    if (candidate.dataset.status === 'pending' && overlaps(row, candidate)) {
                        setStatus(candidate, 'rejected', `Otomatis: bertabrakan dengan pengajuan #${row.dataset.requestId} yang diterima.`);
                    }
                });
            }

            updateCounts();
            updateFifo();
            document.querySelector('#approval-table')
                .closest('.surface-card')
                .querySelector('[data-filter-search]')
                .dispatchEvent(new Event('input', { bubbles: true }));
            document.dispatchEvent(new CustomEvent('dashboard-toast', {
                detail: status === 'approved'
                    ? 'Pengajuan diterima. Jadwal beririsan otomatis ditolak.'
                    : 'Pengajuan ditolak dan alasan dicatat.',
            }));
        };

        document.querySelector('#approval-table').addEventListener('click', (event) => {
            const button = event.target.closest('[data-local-action]');
            const row = button?.closest('[data-request-row]');
            if (!button || !row || row.dataset.status !== 'pending' || button.disabled) {
                return;
            }

            if (button.dataset.localAction === 'approved') {
                finishDecision(row, 'approved');
                return;
            }

            rejectingRow = row;
            rejectionForm.reset();
            rejectionDialog.showModal();
            rejectionForm.elements.reason.focus();
        });

        rejectionForm.addEventListener('submit', (event) => {
            event.preventDefault();
            const reason = rejectionForm.elements.reason.value.trim();
            rejectionForm.elements.reason.setCustomValidity(reason ? '' : 'Alasan penolakan wajib diisi.');
            if (!rejectionForm.reportValidity() || !rejectingRow) {
                return;
            }

            finishDecision(rejectingRow, 'rejected', reason);
            rejectionDialog.close();
            rejectingRow = null;
        });

        document.querySelectorAll('[data-close-rejection]').forEach((button) => {
            button.addEventListener('click', () => {
                rejectionDialog.close();
                rejectingRow = null;
            });
        });
        rejectionDialog.addEventListener('close', () => {
            rejectingRow = null;
        });
        document.getElementById('audit-search').addEventListener('input', updateAuditFilter);
        updateCounts();
        updateFifo();
    })();
</script>
@endsection
