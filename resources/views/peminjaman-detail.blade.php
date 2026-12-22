@extends('layouts.dashboard')

@section('sidebar-menu')
    <a href="{{ route('mahasiswa.dashboard') }}#dashboard">
        <i class="bi bi-grid" aria-hidden="true"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('mahasiswa.dashboard') }}#history" class="is-active" aria-current="page">
        <i class="bi bi-clock-history" aria-hidden="true"></i>
        <span>Riwayat Pengajuan</span>
    </a>
@endsection

@section('content')
@php
    $statusLabel = match ($booking->status) {
        'pending' => 'Menunggu',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'cancelled' => 'Dibatalkan',
    };
@endphp

<section class="dashboard-view page-content-stack" aria-labelledby="booking-detail-title">
    <header class="page-heading">
        <div>
            <p class="page-eyebrow">Detail pengajuan</p>
            <h1 id="booking-detail-title">{{ $booking->activity_name }}</h1>
            <p>Status terkini: <strong>{{ $statusLabel }}</strong></p>
        </div>
        <a class="btn-secondary" href="{{ route('mahasiswa.dashboard') }}#history">
            <i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali
        </a>
    </header>

    @if (session('success'))
        <div class="notice-card" role="status">{{ session('success') }}</div>
    @endif

    <div class="split-grid">
        <section class="surface-card">
            <div class="surface-header">
                <div><h2>Informasi peminjaman</h2><p>Data kegiatan yang diajukan.</p></div>
                <span class="status {{ $booking->status }}">{{ $statusLabel }}</span>
            </div>
            <div class="surface-body page-content-stack">
                <dl class="detail-list">
                    <div><dt>Ruangan</dt><dd>{{ $booking->room->name }} · {{ $booking->room->location }}</dd></div>
                    <div><dt>Tanggal</dt><dd>{{ \Illuminate\Support\Carbon::parse($booking->start_date)->locale('id')->translatedFormat('d M Y') }}@if ($booking->start_date !== $booking->end_date)–{{ \Illuminate\Support\Carbon::parse($booking->end_date)->locale('id')->translatedFormat('d M Y') }}@endif</dd></div>
                    <div><dt>Waktu</dt><dd>{{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }} WIB</dd></div>
                    <div><dt>Peserta</dt><dd>{{ $booking->participant_count }} orang</dd></div>
                    <div><dt>Kegiatan</dt><dd>{{ $booking->activity_description }}</dd></div>
                    @if ($booking->applicant_note)
                        <div><dt>Catatan</dt><dd>{{ $booking->applicant_note }}</dd></div>
                    @endif
                    @if ($booking->rejection_note)
                        <div><dt>Alasan penolakan</dt><dd>{{ $booking->rejection_note }}</dd></div>
                    @endif
                </dl>
                <a class="btn-primary" href="{{ route('mahasiswa.peminjaman.document', $booking) }}">
                    <i class="bi bi-download" aria-hidden="true"></i> Unduh dokumen pendukung
                </a>
            </div>
        </section>

        <aside class="surface-card">
            <div class="surface-header">
                <div><h2>Riwayat status</h2><p>Perubahan status pengajuan.</p></div>
            </div>
            <div class="surface-body">
                <ol class="history-list">
                    @forelse ($booking->statusHistories as $history)
                        <li>
                            @php
                                $historyLabel = match ($history->new_status) {
                                    'pending' => 'Menunggu',
                                    'approved' => 'Disetujui',
                                    'rejected' => 'Ditolak',
                                    'cancelled' => 'Dibatalkan',
                                };
                            @endphp
                            <strong>{{ $historyLabel }}</strong>
                            <span>{{ $history->created_at->locale('id')->translatedFormat('d M Y, H.i') }} WIB</span>
                        </li>
                    @empty
                        <li><span>Belum ada riwayat status.</span></li>
                    @endforelse
                </ol>

                @if ($booking->status === 'pending')
                    <form method="POST" action="{{ route('mahasiswa.peminjaman.destroy', $booking) }}" onsubmit="return confirm('Batalkan pengajuan ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn-danger" type="submit">Batalkan pengajuan</button>
                    </form>
                @else
                    <p class="field-hint">Pengajuan yang sudah diproses tidak dapat dibatalkan.</p>
                @endif
            </div>
        </aside>
    </div>
</section>
@endsection
