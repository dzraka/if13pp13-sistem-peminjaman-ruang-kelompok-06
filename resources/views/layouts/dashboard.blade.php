@extends('layouts.base')

@section('body')
<div class="min-h-screen flex">
    {{-- Sidebar --}}
    <aside class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between shrink-0 fixed inset-y-0 left-0 z-30">
        <div>
            {{-- Brand / Logo UISI --}}
            <div class="px-6 py-5 border-b border-slate-100 flex items-center gap-3">
                <img src="{{ asset('images/logo-uisi.png') }}" alt="Logo UISI" class="h-10 w-auto object-contain">
                <div>
                    <span class="block text-xs font-bold tracking-wider text-red-600 uppercase">PORTAL PEMINJAMAN</span>
                    <span class="block text-[11px] text-slate-400 font-medium leading-none">Universitas Semen Indonesia</span>
                </div>
            </div>
            <div class="dashboard-topbar-user">
                @if ($dashboardRole === 'mahasiswa')
                    <a class="btn-quiet" href="{{ route('mahasiswa.notifikasi') }}" aria-label="Buka notifikasi">
                        <i class="bi bi-bell" aria-hidden="true"></i>
                    </a>
                @else
                    <button class="btn-quiet" type="button" data-toast="Tidak ada notifikasi baru." aria-label="Notifikasi">
                        <i class="bi bi-bell" aria-hidden="true"></i>
                    </button>
                @endif
                <span class="dashboard-avatar" aria-hidden="true">{{ $dashboardInitials }}</span>
                <span class="dashboard-user-copy">
                    <strong>{{ $dashboardName }}</strong>
                    <small>{{ $dashboardRole === 'admin' ? 'Administrator' : 'Mahasiswa' }}</small>
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="dashboard-logout" type="submit">
                        <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </header>

        {{-- Content Area --}}
        <main class="flex-1 p-8">
            @yield('content')
        </main>
    </div>
</div>
@endsection
