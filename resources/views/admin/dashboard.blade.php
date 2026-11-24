@extends('layouts.dashboard')

@section('sidebar-menu')
    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold bg-red-50 text-red-600 transition-colors">
        <i class="bi bi-grid text-base"></i>
        <span>Dashboard Admin</span>
    </a>
    <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors">
        <i class="bi bi-inbox text-base"></i>
        <span>Persetujuan Masuk</span>
        <span class="ml-auto bg-red-600 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">
            {{ $pendingCount ?? 0 }}
        </span>
    </a>
    <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors">
        <i class="bi bi-calendar-week text-base"></i>
        <span>Jadwal Ruangan</span>
    </a>
    <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors">
        <i class="bi bi-door-open text-base"></i>
        <span>Kelola Ruangan</span>
    </a>
    <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors">
        <i class="bi bi-clock-history text-base"></i>
        <span>Riwayat & Audit Trail</span>
    </a>
@endsection

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    {{-- Header & Breadcrumb --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Pusat Kelola & Verifikasi Peminjaman</h1>
            <p class="text-xs text-slate-500 mt-1">Pantau antrean pengajuan ruangan masuk berdasarkan urutan dan ketersediaan slot.</p>
        </div>
        <div class="text-xs text-slate-400 font-medium">
            <span>Admin</span>
            <span class="mx-1.5 text-slate-300">/</span>
            <span class="text-slate-700 font-semibold">Dashboard Approval</span>
        </div>
    </div>

    {{-- Stats Cards Ringkasan --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shrink-0">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <div>
                <span class="text-xs text-slate-500 font-medium">Menunggu Review</span>
                <h3 class="text-xl font-bold text-slate-900">{{ $pendingCount ?? 0 }}</h3>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">
                <i class="bi bi-check2-circle"></i>
            </div>
            <div>
                <span class="text-xs text-slate-500 font-medium">Disetujui Bulan Ini</span>
                <h3 class="text-xl font-bold text-slate-900">{{ $approvedCount ?? 0 }}</h3>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl shrink-0">
                <i class="bi bi-x-circle"></i>
            </div>
            <div>
                <span class="text-xs text-slate-500 font-medium">Ditolak / Bentrok</span>
                <h3 class="text-xl font-bold text-slate-900">{{ $rejectedCount ?? 0 }}</h3>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shrink-0">
                <i class="bi bi-door-open"></i>
            </div>
            <div>
                <span class="text-xs text-slate-500 font-medium">Ruang Terdaftar</span>
                <h3 class="text-xl font-bold text-slate-900">{{ $roomCount ?? 0 }}</h3>
            </div>
        </div>
    </div>

    {{-- Main Table Antrean Pengajuan --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-base font-bold text-slate-900">Daftar Antrean Pengajuan</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-red-50 text-red-600 border border-red-200">
                        Urutan Masuk
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-1">Tinjau berkas pendukung dan setujui atau tolak pengajuan mahasiswa.</p>
            </div>

            <div class="flex items-center gap-3">
                <div class="relative">
                    <input 
                        type="text" 
                        placeholder="Cari ruang / kegiatan..." 
                        class="pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-red-500 transition w-56"
                    >
                    <i class="bi bi-search text-slate-400 absolute left-3 top-2.5 text-xs"></i>
                </div>
            </div>
        </div>

        {{-- Table Content --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-200/70 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="py-3 px-6">Urutan</th>
                        <th class="py-3 px-6">Peminjam & Kegiatan</th>
                        <th class="py-3 px-6">Ruang & Tanggal</th>
                        <th class="py-3 px-6">Waktu</th>
                        <th class="py-3 px-6">Dokumen</th>
                        <th class="py-3 px-6">Status</th>
                        <th class="py-3 px-6 text-right">Aksi Keputusan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse ($antreanList ?? [] as $index => $item)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-4 px-6 font-bold text-red-600">
                                #{{ $index + 1 }}
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-bold text-slate-800">{{ $item->user?->name ?? '-' }}</div>
                                <div class="text-[11px] text-slate-400">NIM: {{ $item->user?->nim ?? '-' }} · {{ $item->user?->department ?? '-' }}</div>
                                <div class="text-xs text-slate-600 mt-1 font-medium">{{ $item->nama_kegiatan }}</div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-semibold text-slate-800">{{ $item->ruang?->nama ?? '-' }}</div>
                                <div class="text-[11px] text-slate-500">{{ $item->tanggal }}</div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-block px-2.5 py-1 bg-slate-100 rounded-lg text-slate-700 font-semibold text-[11px]">
                                    {{ $item->waktu_mulai }} - {{ $item->waktu_selesai }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                @if (!empty($item->dokumen_url))
                                    <a href="{{ $item->dokumen_url }}" target="_blank" class="inline-flex items-center gap-1.5 text-red-600 hover:text-red-700 font-medium">
                                        <i class="bi bi-file-earmark-pdf text-base"></i>
                                        <span>Lihat Berkas</span>
                                    </a>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right space-x-2">
                                <button type="button" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs transition inline-flex items-center gap-1 shadow-sm">
                                    <i class="bi bi-check-lg"></i>
                                    <span>Setujui</span>
                                </button>
                                <button type="button" class="px-3 py-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 font-semibold text-xs transition inline-flex items-center gap-1">
                                    <i class="bi bi-x-lg"></i>
                                    <span>Tolak</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 px-6 text-center text-slate-400">
                                <div class="flex flex-col items-center justify-center">
                                    <i class="bi bi-inbox text-4xl text-slate-300 mb-2"></i>
                                    <p class="text-xs font-medium text-slate-600">Tidak ada antrean pengajuan yang menunggu</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">Semua pengajuan peminjaman ruang telah diproses atau belum ada pengajuan baru.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100 bg-slate-50/50 flex items-center justify-between text-xs text-slate-500">
            <span>Menampilkan data antrean aktif</span>
        </div>
    </div>
</div>
@endsection
