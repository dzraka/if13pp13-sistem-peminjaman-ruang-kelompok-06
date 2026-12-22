<header class="topbar">
    <div class="topbar-title">
        <strong>Sistem Informasi Peminjaman Ruang Kelas</strong>
        <span>Universitas Internasional Semen Indonesia</span>
    </div>

    <div class="topbar-user">
        <span class="avatar" aria-hidden="true">{{ $userInitial }}</span>
        <span class="user-copy">
            <strong>{{ $user->name }}</strong>
            <span>{{ $isAdmin ? 'Administrator' : 'Mahasiswa' }}</span>
        </span>
        <form class="logout-form" method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="logout-button" type="submit">Keluar</button>
        </form>
    </div>
</header>
