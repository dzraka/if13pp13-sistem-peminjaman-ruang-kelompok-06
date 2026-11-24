<aside class="sidebar">
    <a class="sidebar-brand" href="{{ route($dashboardRoute) }}" aria-label="Dashboard UISI">
        <img class="sidebar-logo" src="{{ asset('image/LogoUisi.png') }}" alt="">
        <span>
            <strong>Sistem Peminjaman Ruang</strong>
            <small>Universitas Internasional Semen Indonesia</small>
        </span>
    </a>

    <p class="nav-group-label">Menu</p>
    <nav class="sidebar-nav" aria-label="Navigasi dashboard">
        <a class="nav-link active" href="#dashboard" aria-current="page">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <rect x="4" y="4" width="6" height="6" rx="1" stroke="currentColor" stroke-width="1.7"/>
                <rect x="14" y="4" width="6" height="6" rx="1" stroke="currentColor" stroke-width="1.7"/>
                <rect x="4" y="14" width="6" height="6" rx="1" stroke="currentColor" stroke-width="1.7"/>
                <rect x="14" y="14" width="6" height="6" rx="1" stroke="currentColor" stroke-width="1.7"/>
            </svg>
            <span>Dashboard</span>
        </a>
        <a class="nav-link" href="#daftar-peminjaman">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M7 3.75h7l4 4v12.5H7a2 2 0 0 1-2-2v-12.5a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                <path d="M14 4v4h4M8.5 12h7M8.5 15.5h7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
            </svg>
            <span>Daftar peminjaman</span>
        </a>
        <a class="nav-link" href="#informasi-ruang">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M4 20V7.5L12 4l8 3.5V20H4Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                <path d="M8 20v-5h8v5M8 9h.01M12 9h.01M16 9h.01M8 12h.01M12 12h.01M16 12h.01" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
            <span>Peminjaman berikutnya</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <span>© {{ now()->year }} UISI</span>
    </div>
</aside>
