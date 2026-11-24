<section class="booking-card" id="daftar-peminjaman">
    <div class="booking-card-header">
        <div><h2>Seluruh peminjaman</h2><p>{{ $totalBookings }} pengajuan tercatat</p></div>
        <div class="table-tools">
            <label class="search-box"><span class="visually-hidden">Cari peminjaman</span><input id="booking-search" type="search" placeholder="Cari ruang atau kegiatan"></label>
            <label><span class="visually-hidden">Filter status</span><select class="status-select" id="status-filter">
                <option value="">Semua status</option><option value="pending">Menunggu</option><option value="approved">Disetujui</option><option value="rejected">Ditolak</option><option value="cancelled">Dibatalkan</option>
            </select></label>
        </div>
    </div>
    <div class="table-wrap">
        <table class="booking-table">
            <thead><tr><th>Ruangan</th><th>Tanggal & waktu</th><th>Kegiatan / pemohon</th><th>Status</th></tr></thead>
            <tbody id="booking-rows">
                @foreach ($bookingRows as $booking)
                    <tr data-status="{{ $booking['status'] }}">
                        <td><span class="table-cell"><strong>{{ $booking['room'] }}</strong><span>{{ $booking['location'] }}</span></span></td>
                        <td><span class="table-cell"><strong>{{ $booking['date'] }}</strong><span>{{ $booking['time'] }}</span></span></td>
                        <td><span class="table-cell"><strong>{{ $booking['activity'] }}</strong><span>{{ $booking['organizer'] }}</span></span></td>
                        <td><span class="status-badge {{ $booking['status'] }}">{{ $booking['status_label'] }}</span></td>
                    </tr>
                @endforeach
                <tr class="empty-row" id="empty-row" @if ($bookingRows->isNotEmpty()) hidden @endif><td colspan="4">Belum ada data peminjaman.</td></tr>
            </tbody>
        </table>
    </div>
</section>
