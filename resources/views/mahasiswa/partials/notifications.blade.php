<section class="dashboard-view page-content-stack" data-dashboard-view="notifications" aria-labelledby="notifications-title">
    <header class="page-heading">
        <div>
            <p class="page-eyebrow">Pusat informasi</p>
            <h1 id="notifications-title">Notifikasi status</h1>
            <p>Pembaruan internal untuk pengajuan dan pembatalan milikmu.</p>
        </div>
        <a class="btn-secondary" href="{{ route('mahasiswa.riwayat') }}"><i class="bi bi-clock-history" aria-hidden="true"></i> Riwayat pengajuan</a>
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
