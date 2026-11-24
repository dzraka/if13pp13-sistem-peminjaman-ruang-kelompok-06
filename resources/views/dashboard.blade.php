@php
    $role = is_object(Auth::user()->role) && isset(Auth::user()->role->value) 
        ? Auth::user()->role->value 
        : (string) (Auth::user()->role ?? 'mahasiswa');
@endphp

@if ($role === 'admin')
    @include('admin.dashboard')
@else
    @include('mahasiswa.dashboard')
@endif
