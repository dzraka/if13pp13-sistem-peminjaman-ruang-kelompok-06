@extends('layouts.dashboard')

@section('content')
    @php
        $userInitial = \Illuminate\Support\Str::of($user->name)->substr(0, 1)->upper();
    @endphp

    <div class="dashboard-shell">
        @include('dashboard.partials.admin-sidebar')

        <div class="workspace" id="dashboard">
            @include('dashboard.partials.topbar')

            <main class="page-content">
                <header class="page-heading">
                    <div>
                        <p class="page-eyebrow">Administrator</p>
                        <h1>Dashboard administrator</h1>
                        <p>Ringkasan peminjaman dan ketersediaan ruang kampus.</p>
                    </div>
                </header>

                @include('dashboard.partials.summary')
                @include('dashboard.partials.admin-bookings')
                @include('dashboard.partials.information')
            </main>
        </div>
    </div>
@endsection
