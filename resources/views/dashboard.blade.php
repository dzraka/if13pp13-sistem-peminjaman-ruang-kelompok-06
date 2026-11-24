@extends('layouts.dashboard')

@section('content')
    @php
        $userName = $user->name;
        $userInitial = \Illuminate\Support\Str::of($userName)->substr(0, 1)->upper();
        $dashboardRoute = $isAdmin ? 'admin.dashboard' : 'mahasiswa.dashboard';
    @endphp

    <div class="dashboard-shell">
        @include('dashboard.partials.sidebar')

        <div class="workspace" id="dashboard">
            @include('dashboard.partials.topbar')

            <main class="page-content">
                <header class="page-heading">
                    <div>
                        <p class="page-eyebrow">Sistem Peminjaman Ruang UISI</p>
                        <h1>Dashboard peminjaman kampus</h1>
                        <p>Selamat datang, {{ $userName }}. Berikut ringkasan peminjaman ruang.</p>
                    </div>
                    <button class="button-primary" type="button" disabled title="Form pengajuan belum tersedia">
                        Peminjaman baru
                    </button>
                </header>

                @include('dashboard.partials.summary')
                @include('dashboard.partials.bookings')
                @include('dashboard.partials.information')

                <p class="page-footnote">Data diperbarui setiap kali halaman dibuka.</p>
            </main>
        </div>
    </div>
@endsection
