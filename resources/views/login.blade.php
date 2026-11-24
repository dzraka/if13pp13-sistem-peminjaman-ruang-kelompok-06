@extends('layouts.base')

@section('body')
<div class="min-h-screen w-full flex flex-col md:flex-row bg-slate-50">
    {{-- Sisi Kiri: Foto Perpustakaan UISI & Banner Info --}}
    <div class="relative hidden md:flex md:w-1/2 lg:w-7/12 bg-slate-900 overflow-hidden items-end p-12">
        <img 
            src="{{ asset('images/login-bg.jpg') }}" 
            alt="Perpustakaan UISI" 
            class="absolute inset-0 w-full h-full object-cover object-center filter brightness-90 contrast-105"
        >
        {{-- Gradient Overlay --}}
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/30 to-transparent"></div>

        {{-- Caption / Welcome Text di atas Gambar --}}
        <div class="relative z-10 text-white max-w-lg mb-4">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/20 backdrop-blur-md text-white text-xs font-medium mb-4">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                Portal Peminjaman Ruang Kampus
            </div>
            <h1 class="text-3xl lg:text-4xl font-bold tracking-tight text-white mb-3 leading-snug">
                Peminjaman Ruang Cepat, Transparan, & Terjadwal
            </h1>
            <p class="text-sm text-slate-200 leading-relaxed font-light">
                Periksa ketersediaan ruang kelas secara real-time, ajukan booking kegiatan mahasiswa, dan pantau status persetujuan berkala dalam satu sistem terintegrasi UISI.
            </p>
        </div>
    </div>

    {{-- Sisi Kanan: Form Login dengan Card Pembungkus --}}
    <div class="flex-1 flex items-center justify-center p-6 sm:p-10 lg:p-14">
        <div class="w-full max-w-md">
            {{-- Card Pembungkus --}}
            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-100 p-8 sm:p-10">
                
                {{-- Logo & Judul Form --}}
                <div class="flex items-center gap-3.5 mb-8">
                    <img src="{{ asset('images/logo-uisi.png') }}" alt="Logo UISI" class="h-12 w-auto object-contain">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900 tracking-tight">Selamat Datang</h2>
                        <p class="text-xs text-slate-500 font-normal">Sistem Informasi Peminjaman Ruang UISI</p>
                    </div>
                </div>

                {{-- Alert Error jika ada --}}
                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs flex items-start gap-3">
                        <i class="bi bi-exclamation-circle-fill text-base shrink-0 text-red-500 mt-0.5"></i>
                        <div>
                            <span class="font-semibold block mb-0.5">Gagal Masuk</span>
                            {{ $errors->first() }}
                        </div>
                    </div>
                @endif

                {{-- Form Login --}}
                <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Email Kampus / Akun
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="bi bi-envelope text-sm"></i>
                            </div>
                            <input 
                                id="email" 
                                type="email" 
                                name="email" 
                                value="{{ old('email') }}" 
                                required 
                                autofocus 
                                placeholder="nama@student.uisi.ac.id" 
                                class="w-full pl-10 pr-4 py-2.5 bg-slate-50/70 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-red-500 focus:bg-white focus:ring-4 focus:ring-red-500/10 transition duration-150"
                            >
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-semibold text-slate-700">
                                Kata Sandi
                            </label>
                            <a href="#" class="text-[11px] font-medium text-red-600 hover:text-red-700">
                                Lupa sandi?
                            </a>
                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="bi bi-lock text-sm"></i>
                            </div>
                            <input 
                                id="password" 
                                type="password" 
                                name="password" 
                                required 
                                placeholder="••••••••" 
                                class="w-full pl-10 pr-10 py-2.5 bg-slate-50/70 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-red-500 focus:bg-white focus:ring-4 focus:ring-red-500/10 transition duration-150"
                            >
                            <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600">
                                <i class="bi bi-eye text-sm" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded text-red-600 border-slate-300 focus:ring-red-500/20">
                            <span class="text-xs text-slate-600">Ingat saya</span>
                        </label>
                    </div>

                    <button 
                        type="submit" 
                        class="w-full py-3 px-4 bg-red-600 hover:bg-red-700 active:bg-red-800 text-white font-semibold rounded-xl text-xs shadow-md shadow-red-600/25 transition-all duration-150 flex items-center justify-center gap-2 group cursor-pointer"
                    >
                        <span>Masuk ke Akun</span>
                        <i class="bi bi-arrow-right text-xs group-hover:translate-x-0.5 transition-transform"></i>
                    </button>
                </form>
        </div>
    </div>
</div>

<script>
function togglePasswordVisibility() {
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.classList.remove('bi-eye');
        eyeIcon.classList.add('bi-eye-slash');
    } else {
        passwordInput.type = 'password';
        eyeIcon.classList.remove('bi-eye-slash');
        eyeIcon.classList.add('bi-eye');
    }
}
</script>
@endsection
