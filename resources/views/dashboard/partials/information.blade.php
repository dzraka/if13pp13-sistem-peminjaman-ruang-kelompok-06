<section class="bottom-grid" aria-label="Informasi peminjaman">
    <article class="info-card" id="informasi-ruang">
        <h2>Peminjaman berikutnya</h2>
        @if ($upcomingBooking)
            <div class="upcoming-content">
                <time class="date-tile">
                    <span>{{ $upcomingBooking['month'] }}</span>
                    <strong>{{ $upcomingBooking['day'] }}</strong>
                </time>
                <span class="upcoming-copy">
                    <strong>{{ $upcomingBooking['activity'] }}</strong>
                    <span>{{ $upcomingBooking['room'] }} · {{ $upcomingBooking['time'] }}</span>
                </span>
            </div>
        @else
            <p class="empty-upcoming">Belum ada peminjaman yang disetujui untuk waktu mendatang.</p>
        @endif
    </article>

    <article class="info-card status-guide">
        <h2>Keterangan status</h2>
        <p><strong>Menunggu</strong> berarti pengajuan belum diputuskan. <strong>Disetujui</strong> berarti ruangan siap digunakan. Pengajuan yang tidak dapat dipenuhi akan ditandai <strong>ditolak</strong>.</p>
    </article>
</section>
