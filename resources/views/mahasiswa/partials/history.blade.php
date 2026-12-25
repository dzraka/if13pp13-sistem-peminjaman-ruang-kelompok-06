<section class="dashboard-view page-content-stack" data-dashboard-view="history" aria-labelledby="history-page-title">
    <header class="page-heading">
        <div>
            <p class="page-eyebrow">Aktivitas akun</p>
            <h1 id="history-page-title">Riwayat pengajuan</h1>
            <p>Lihat kembali jadwal dan status permohonan yang sudah kamu kirim.</p>
        </div>
        <a class="btn-primary" href="{{ route('mahasiswa.peminjaman.create') }}"><i class="bi bi-plus-lg" aria-hidden="true"></i> Ajukan ruangan</a>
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
                                <a class="btn-blue" href="{{ route('mahasiswa.peminjaman.show', $booking['id']) }}">Detail</a>
                            </td>
                            <td>
                                @if ($booking['status'] === 'pending')
                                    <form method="POST" action="{{ route('mahasiswa.peminjaman.destroy', $booking['id']) }}" style="display:inline" onsubmit="return confirm('Yakin ingin membatalkan peminjaman ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn-danger" type="submit">Batalkan</button>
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
