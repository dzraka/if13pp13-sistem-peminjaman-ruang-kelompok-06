<section class="stats-grid" aria-label="Ringkasan peminjaman">
    <article class="stat-card">
        <span>Total peminjaman</span>
        <strong>{{ $totalBookings }}</strong>
    </article>
    <article class="stat-card">
        <span>Menunggu persetujuan</span>
        <strong>{{ $pendingBookings }}</strong>
    </article>
    <article class="stat-card">
        <span>Disetujui</span>
        <strong>{{ $approvedBookings }}</strong>
    </article>
</section>
