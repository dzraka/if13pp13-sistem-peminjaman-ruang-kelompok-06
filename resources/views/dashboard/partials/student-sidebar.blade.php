<aside class="sidebar">
    <a class="sidebar-brand" href="{{ route('mahasiswa.dashboard') }}" aria-label="Dashboard mahasiswa UISI">
        <img class="sidebar-logo" src="{{ asset('image/LogoUisi.png') }}" alt="">
        <span>
            <strong>Sistem Peminjaman Ruang</strong>
            <small>Dashboard mahasiswa</small>
        </span>
    </a>
    <p class="nav-group-label">Menu mahasiswa</p>
    <nav class="sidebar-nav" aria-label="Navigasi mahasiswa">
        <a class="nav-link active" href="#dashboard"><span>Ringkasan</span></a>
        <a class="nav-link" href="#daftar-peminjaman"><span>Peminjaman saya</span></a>
    </nav>
    <div class="sidebar-footer"><span>© {{ now()->year }} UISI</span></div>
</aside>
