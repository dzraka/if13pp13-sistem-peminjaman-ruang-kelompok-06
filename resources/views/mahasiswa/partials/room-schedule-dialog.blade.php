<dialog class="dialog" id="room-schedule-dialog" aria-labelledby="room-schedule-dialog-title">
    <div class="dialog-header">
        <div>
            <h2 id="room-schedule-dialog-title">Jadwal penggunaan ruangan</h2>
            <p class="room-schedule-meta" id="room-schedule-dialog-meta"></p>
        </div>
        <button class="dialog-close" type="button" data-close-room-dialog aria-label="Tutup">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>
    </div>
    <div class="dialog-body">
        <div class="card room-schedule-note" id="room-schedule-dummy-note" hidden>
        </div>
        <div class="table-wrap room-schedule-detail-wrap">
            <table class="data-table room-schedule-detail-table">
                <thead>
                    <tr>
                        <th scope="col">Jam</th>
                        <th scope="col">Jadwal</th>
                    </tr>
                </thead>
                <tbody id="room-schedule-dialog-body"></tbody>
            </table>
        </div>
    </div>
    <div class="dialog-footer">
        <button class="btn-secondary" type="button" data-close-room-dialog>Tutup</button>
        <button class="btn-primary" type="button" id="room-schedule-book-btn" data-booking-url="{{ route('mahasiswa.peminjaman.create') }}">
            <i class="bi bi-plus-lg" aria-hidden="true"></i> Ajukan ruangan ini
        </button>
    </div>
</dialog>
