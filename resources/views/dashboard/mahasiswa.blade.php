@extends('layouts.dashboard')

@section('content')
    @php
        $userInitial = \Illuminate\Support\Str::of($user->name)->substr(0, 1)->upper();
    @endphp

    <div class="dashboard-shell">
        @include('dashboard.partials.student-sidebar')

        <div class="workspace" id="dashboard">
            @include('dashboard.partials.topbar')

            <main class="page-content">
                <header class="page-heading">
                    <div>
                        <p class="page-eyebrow">Mahasiswa</p>
                        <h1>Dashboard mahasiswa</h1>
                        <p>Ringkasan peminjaman dan ketersediaan ruang kampus.</p>
                    </div>
                </header>

                @include('dashboard.partials.summary')
                @include('dashboard.partials.student-bookings')
                @include('dashboard.partials.information')
            </main>
        </div>
    </div>
@endsection
