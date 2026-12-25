@extends('layouts.dashboard')

@section('sidebar-menu')
    @include('mahasiswa.partials.sidebar')
@endsection

@section('content')
    @include('mahasiswa.partials.styles')

    @switch($studentPage)
        @case('dashboard')
            @include('mahasiswa.partials.overview')
            @break
        @case('booking')
            @include('mahasiswa.partials.booking')
            @include('mahasiswa.partials.booking-scripts')
            @break
        @case('rooms')
            @include('mahasiswa.partials.rooms')
            @include('mahasiswa.partials.room-scripts')
            @break
        @case('history')
            @include('mahasiswa.partials.history')
            @break
        @case('notifications')
            @include('mahasiswa.partials.notifications')
            @include('mahasiswa.partials.notification-scripts')
            @break
    @endswitch
@endsection
