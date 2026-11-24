@extends('layouts.dashboard')

@section('sidebar-menu')
    <a href="{{ route('mahasiswa.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold bg-red-50 text-red-600 transition-colors">
        <i class="bi bi-grid text-base"></i>
        <span>Dashboard</span>
    </a>
    <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors">
        <i class="bi bi-door-open text-base"></i>
        <span>Daftar Ruangan</span>
    </a>
    <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors">
        <i class="bi bi-clock-history text-base"></i>
        <span>Riwayat Pengajuan</span>
    </a>
@endsection

@section('content')
<div class="max-w-7xl mx-auto space-y-8">
    {{-- Top Greeting Banner --}}
    <div class="bg-gradient-to-r from-red-600 to-rose-700 rounded-3xl p-6 sm:p-8 text-white relative overflow-hidden shadow-lg shadow-red-600/15">
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div class="space-y-2 max-w-xl">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 backdrop-blur-md text-white text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Semester Aktif
                </span>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">
                    Halo, {{ Auth::user()->name ?? 'Mahasiswa' }}!
                </h1>
                <p class="text-xs sm:text-sm text-red-100 font-light leading-relaxed">
                    Selamat datang di Portal Peminjaman Ruang Kelas UISI. Pantau status antrean berkas dan cek ketersediaan ruang kelas secara real-time.
                </p>
            </div>
            <div class="flex items-center gap-3">
                <span class="px-4 py-2 rounded-2xl bg-white/20 text-white font-medium text-xs backdrop-blur-sm inline-flex items-center gap-2">
                    <i class="bi bi-calendar3"></i>
                    <span>Tahun Ajaran 2026/2027</span>
                </span>
            </div>
        </div>
    </div>

    {{-- Stats Cards Ringkasan Mahasiswa --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center text-xl shrink-0">
                <i class="bi bi-file-earmark-text"></i>
            </div>
            <div>
                <span class="text-xs text-slate-500 font-medium">Total Pengajuan Anda</span>
                <h3 class="text-xl font-bold text-slate-900">{{ $totalPengajuan ?? 0 }}</h3>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shrink-0">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <div>
                <span class="text-xs text-slate-500 font-medium">Sedang Diproses</span>
                <h3 class="text-xl font-bold text-slate-900">{{ $pengajuanDiproses ?? 0 }}</h3>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">
                <i class="bi bi-check-circle"></i>
            </div>
            <div>
                <span class="text-xs text-slate-500 font-medium">Disetujui Admin</span>
                <h3 class="text-xl font-bold text-slate-900">{{ $pengajuanDisetujui ?? 0 }}</h3>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center text-xl shrink-0">
                <i class="bi bi-door-closed"></i>
            </div>
            <div>
                <span class="text-xs text-slate-500 font-medium">Ruang Tersedia Hari Ini</span>
                <h3 class="text-xl font-bold text-slate-900">{{ $ruangTersedia ?? 0 }}</h3>
            </div>
        </div>
    </div>

    {{-- Content Layout: Status Pengajuan Terkini & Ruang Populer --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        {{-- Kolom Kiri: Tabel Status Pengajuan Mahasiswa Terkini --}}
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Status Pengajuan Terakhir Anda</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Pantau tahapan verifikasi berkas peminjaman oleh admin.</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-200/70 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                            <th class="py-3 px-6">Kegiatan</th>
                            <th class="py-3 px-6">Ruang & Tanggal</th>
                            <th class="py-3 px-6">Waktu</th>
                            <th class="py-3 px-6">Status</th>
                            <th class="py-3 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($pengajuanList ?? [] as $pengajuan)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-4 px-6">
                                    <div class="font-bold text-slate-800">{{ $pengajuan->nama_kegiatan }}</div>
                                    <div class="text-[11px] text-slate-400">Diajukan: {{ $pengajuan->created_at?->format('d M Y, H:i') }}</div>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="font-semibold text-slate-800">{{ $pengajuan->ruang?->nama ?? '-' }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $pengajuan->tanggal }}</div>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="px-2.5 py-1 bg-slate-100 rounded-lg text-slate-700 font-semibold text-[11px]">
                                        {{ $pengajuan->waktu_mulai }} - {{ $pengajuan->waktu_selesai }}
                                    </span>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        {{ $pengajuan->status }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <button type="button" class="text-xs font-semibold text-slate-600 hover:text-slate-800 bg-slate-100 px-3 py-1.5 rounded-xl">
                                        Detail
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 px-6 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="bi bi-inbox text-4xl text-slate-300 mb-2"></i>
                                        <p class="text-xs font-medium text-slate-600">Belum ada data pengajuan</p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">Pengajuan peminjaman ruangan yang Anda buat akan muncul di sini.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Kolom Kanan: Live Ruangan & Panduan Mahasiswa --}}
        <div class="lg:col-span-4 space-y-6">
            {{-- Card Info Jadwal Ruangan Terbuka --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Ruang Siap Pakai Hari Ini</h3>
                    <span class="text-[11px] text-emerald-600 font-bold">Live Status</span>
                </div>
                <div class="space-y-3">
                    @forelse ($ruangList ?? [] as $ruang)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <div>
                                <div class="text-xs font-bold text-slate-800">{{ $ruang->nama }}</div>
                                <div class="text-[11px] text-slate-500">Kapasitas {{ $ruang->kapasitas }} orang</div>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">Tersedia</span>
                        </div>
                    @empty
                        <div class="text-center py-6 text-slate-400">
                            <i class="bi bi-door-closed text-2xl text-slate-300 mb-1 block"></i>
                            <span class="text-xs">Data ketersediaan ruang belum dimuat.</span>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
