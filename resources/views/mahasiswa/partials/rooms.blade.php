<section class="dashboard-view page-content-stack" data-dashboard-view="rooms" aria-labelledby="rooms-page-title">
    <header class="page-heading">
        <div>
            <p class="page-eyebrow">Informasi fasilitas</p>
            <h1 id="rooms-page-title">Daftar &amp; ketersediaan ruangan</h1>
            <p>Pilih tanggal untuk melihat jadwal penggunaan setiap ruangan per jam.</p>
        </div>
        <a class="btn-primary" href="{{ route('mahasiswa.peminjaman.create') }}">
            <i class="bi bi-plus-lg" aria-hidden="true"></i> Ajukan ruangan
        </a>
    </header>

    <section class="surface-card" aria-labelledby="room-schedule-title">
        <div class="surface-header room-schedule-header">
            <div>
                <h2 id="room-schedule-title">Jadwal penggunaan ruangan</h2>
                <p id="room-schedule-date-label"></p>
            </div>
            <div class="room-schedule-controls">
                <label class="search-control">
                    <span class="visually-hidden">Cari ruangan</span>
                    <input class="control" type="search" placeholder="Cari nama ruangan..." data-room-search>
                </label>
                <div class="room-date-navigation" aria-label="Pilih tanggal jadwal">
                    <button class="btn-quiet" type="button" data-change-room-date="-1" aria-label="Hari sebelumnya">
                        <i class="bi bi-chevron-left" aria-hidden="true"></i>
                    </button>
                    <label class="visually-hidden" for="room-schedule-date">Tanggal jadwal</label>
                    <input class="control" id="room-schedule-date" type="date" value="{{ $selectedRoomDate }}" data-room-date>
                    <button class="btn-quiet" type="button" data-change-room-date="1" aria-label="Hari berikutnya">
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="surface-body">
            <div class="table-wrap room-schedule-grid-wrap">
                <table class="data-table room-schedule-grid" aria-label="Jadwal ruangan berdasarkan jam">
                    <thead>
                        <tr>
                            <th scope="col">Ruangan</th>
                            <th scope="col">Kapasitas</th>
                            <th scope="col">0–5</th>
                            @foreach (range(6, 20) as $hour)
                                <th scope="col">{{ $hour }}</th>
                            @endforeach
                            <th scope="col">21–23</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($roomCatalog as $room)
                            <tr
                                data-room-row
                                data-room-name="{{ \Illuminate\Support\Str::lower($room['name'].' '.$room['capacity']) }}"
                                data-schedule-room="{{ $room['name'] }}"
                            >
                                <th class="room-schedule-name" scope="row">
                                    <a
                                        class="room-name-button"
                                        href="{{ route('mahasiswa.ruangan.kelas', ['room' => $room['id'], 'date' => $selectedRoomDate]) }}"
                                        data-room-schedule-link
                                        data-schedule-url="{{ route('mahasiswa.ruangan.kelas', $room['id']) }}"
                                        aria-label="Lihat jadwal {{ $room['name'] }}"
                                    >{{ $room['name'] }}</a>
                                </th>
                                <td class="room-schedule-capacity">{{ $room['capacity'] }}</td>
                                <td><span class="room-hour-slot is-closed" aria-label="Di luar jam layanan"></span></td>
                                @foreach (range(6, 20) as $hour)
                                    <td>
                                        <a
                                            class="room-hour-slot room-hour-slot-link is-available"
                                            href="{{ route('mahasiswa.ruangan.kelas', ['room' => $room['id'], 'date' => $selectedRoomDate, 'hour' => $hour]) }}"
                                            data-room-hour
                                            data-hour="{{ $hour }}"
                                            data-room-schedule-link
                                            data-schedule-url="{{ route('mahasiswa.ruangan.kelas', $room['id']) }}"
                                            aria-label="Cek jadwal {{ $room['name'] }} pukul {{ sprintf('%02d', $hour) }}.00"
                                        ></a>
                                    </td>
                                @endforeach
                                <td><span class="room-hour-slot is-closed" aria-label="Di luar jam layanan"></span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="19">
                                    <div class="empty-state">Belum ada ruangan yang tersedia.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="room-schedule-legend" aria-label="Keterangan warna jadwal">
                <span><i class="room-hour-slot is-available" aria-hidden="true"></i> Tersedia</span>
                <span><i class="room-hour-slot is-partial" aria-hidden="true"></i> Tersedia sebagian / menunggu</span>
                <span><i class="room-hour-slot is-approved" aria-hidden="true"></i> Dipinjam</span>
                <span><i class="room-hour-slot is-class" aria-hidden="true"></i> Kelas reguler</span>
                <span><i class="room-hour-slot is-closed" aria-hidden="true"></i> Di luar jam layanan</span>
            </div>
            <p class="room-schedule-help">Pilih salah satu jam untuk melihat rincian jadwal ruangan.</p>

            <p class="empty-state room-search-empty" id="room-empty" hidden>
                <i class="bi bi-search" aria-hidden="true"></i> Tidak ada ruangan yang cocok.
            </p>
        </div>
    </section>
</section>
