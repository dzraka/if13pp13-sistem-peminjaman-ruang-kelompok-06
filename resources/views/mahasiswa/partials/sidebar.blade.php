<a
    href="{{ route('mahasiswa.dashboard') }}"
    @class(['is-active' => request()->routeIs('mahasiswa.dashboard')])
    @if (request()->routeIs('mahasiswa.dashboard')) aria-current="page" @endif
>
    <i class="bi bi-grid" aria-hidden="true"></i>
    <span>Dashboard</span>
</a>
<a
    href="{{ route('mahasiswa.peminjaman.create') }}"
    @class(['is-active' => request()->routeIs('mahasiswa.peminjaman.create')])
    @if (request()->routeIs('mahasiswa.peminjaman.create')) aria-current="page" @endif
>
    <i class="bi bi-file-earmark-plus" aria-hidden="true"></i>
    <span>Ajukan Peminjaman</span>
</a>
<a
    href="{{ route('mahasiswa.ruangan.index') }}"
    @class(['is-active' => request()->routeIs('mahasiswa.ruangan.*')])
    @if (request()->routeIs('mahasiswa.ruangan.index')) aria-current="page" @endif
>
    <i class="bi bi-door-open" aria-hidden="true"></i>
    <span>Daftar Ruangan</span>
</a>
<a
    href="{{ route('mahasiswa.riwayat') }}"
    @class(['is-active' => request()->routeIs('mahasiswa.riwayat', 'mahasiswa.peminjaman.show')])
    @if (request()->routeIs('mahasiswa.riwayat')) aria-current="page" @endif
>
    <i class="bi bi-clock-history" aria-hidden="true"></i>
    <span>Riwayat Pengajuan</span>
</a>
<a
    href="{{ route('mahasiswa.notifikasi') }}"
    @class(['is-active' => request()->routeIs('mahasiswa.notifikasi')])
    @if (request()->routeIs('mahasiswa.notifikasi')) aria-current="page" @endif
>
    <i class="bi bi-bell" aria-hidden="true"></i>
    <span>Notifikasi</span>
    <span class="menu-count" data-notification-count>2</span>
</a>
