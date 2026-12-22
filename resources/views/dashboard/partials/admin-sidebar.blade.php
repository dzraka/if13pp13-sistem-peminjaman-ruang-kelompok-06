<aside class="sidebar">
    <a class="sidebar-brand" href="{{ route('admin.dashboard') }}" aria-label="Dashboard admin UISI">
        <img class="sidebar-logo" src="{{ asset('image/LogoUisi.png') }}" alt="">
        <span>
            <strong>Sistem Peminjaman Ruang</strong>
            <small>Dashboard administrator</small>
        </span>
    </a>
    <p class="nav-group-label">Menu admin</p>
    <nav class="sidebar-nav" aria-label="Navigasi admin">
        <a class="nav-link active" href="#dashboard"><span>Ringkasan</span></a>
        <a class="nav-link" href="#daftar-peminjaman"><span>Seluruh peminjaman</span></a>
    </nav>
    <div class="sidebar-footer"><span>© {{ now()->year }} UISI</span></div>
</aside>
