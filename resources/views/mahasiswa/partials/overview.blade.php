<section class="dashboard-view page-content-stack" data-dashboard-view="dashboard" aria-labelledby="student-dashboard-title">
    <header class="dashboard-banner">
        <div class="dashboard-banner-copy">
            <span class="semester-pill">Tahun ajaran 2026/2027</span>
            <h1 id="student-dashboard-title">Halo, {{ $studentName }}!</h1>
            <p>Rencanakan kegiatan kampus dengan lebih tenang. Ajukan ruang, pantau kabar terbaru, dan lihat riwayat peminjamanmu dari satu tempat.</p>
        </div>
        <a class="btn-primary" href="{{ route('mahasiswa.peminjaman.create') }}">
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

    <div class="notice-card" style="background-color: #fff7e9; border-color: #ae751e;">
        <strong>Ingat sebelum mengirim.</strong><br>
        Pilih ruangan sesuai jumlah peserta, pastikan waktu kegiatan sudah tepat, dan lampirkan dokumen pengajuan yang diminta.
    </div>

    <div class="full-grid">
        <section class="surface-card">
            <div class="surface-header">
                <div>
                    <h2>Perkembangan pengajuan</h2>
                    <p>Ringkasan status pengajuan terakhirmu.</p>
                </div>
                <a class="btn-secondary" href="{{ route('mahasiswa.riwayat') }}">Lihat riwayat</a>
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

    </div>
</section>
