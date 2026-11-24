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

            {{-- Navigation Menu --}}
            <div class="px-4 py-5">
                <div class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider px-3 mb-2">
                    Menu Aplikasi
                </div>
                <nav class="space-y-1">
                    @yield('sidebar-menu')
                </nav>
            </div>
        </div>

        {{-- Sidebar Footer: Help & Logout --}}
        <div class="p-4 border-t border-slate-100 space-y-4">
            <div class="bg-slate-50 rounded-xl p-3 border border-slate-100">
                <div class="flex items-center gap-2 text-slate-700 text-xs font-semibold mb-1">
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 text-xs font-medium text-slate-600 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors cursor-pointer">
                    <i class="bi bi-box-arrow-right text-base"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Container --}}
    <div class="flex-1 pl-64 flex flex-col min-h-screen">
        {{-- Topbar --}}
        <header class="h-16 bg-white border-b border-slate-200 px-8 flex items-center justify-between sticky top-0 z-20">
            <div>
                <h2 class="text-sm font-semibold text-slate-800">Sistem Informasi Peminjaman</h2>
                <p class="text-[11px] text-slate-400"></p>
            </div>

            <div class="flex items-center gap-5">
                {{-- Notification Button --}}
                <button type="button" class="relative p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-50 rounded-full transition-colors">
                    <i class="bi bi-bell text-lg"></i>
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full"></span>
                </button>

                {{-- User Profile Pill --}}
                <div class="flex items-center gap-3 pl-4 border-l border-slate-200">
                    <div class="w-9 h-9 rounded-full bg-red-100 text-red-700 font-bold flex items-center justify-center text-xs">
                        {{ strtoupper(substr(Auth::user()->name ?? 'US', 0, 2)) }}
                    </div>
                    <div class="text-left">
                        <div class="text-xs font-semibold text-slate-800">{{ Auth::user()->name ?? 'Pengguna UISI' }}</div>
                        <div class="text-[11px] text-slate-400 capitalize">{{ Auth::user()->role?->value ?? Auth::user()->role ?? 'Mahasiswa' }}</div>
                    </div>
                    <i class="bi bi-chevron-down text-xs text-slate-400 ml-1"></i>
                </div>
            </div>
        </header>

        {{-- Content Area --}}
        <main class="flex-1 p-8">
            @yield('content')
        </main>
    </div>
</div>
@endsection
