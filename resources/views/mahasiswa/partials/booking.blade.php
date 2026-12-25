<section class="dashboard-view page-content-stack" data-dashboard-view="booking" aria-labelledby="booking-page-title">
    <header class="page-heading">
        <div>
            <p class="page-eyebrow">Peminjaman ruang</p>
            <h1 id="booking-page-title">Ajukan penggunaan ruangan</h1>
            <p>Isi detail kegiatan dan jadwal yang kamu butuhkan untuk menyiapkan permohonan.</p>
        </div>
        <a class="btn-secondary" href="{{ route('mahasiswa.dashboard') }}"><i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali</a>
    </header>

    <form class="surface-card" method="POST" action="{{ route('mahasiswa.peminjaman.store') }}" enctype="multipart/form-data" data-booking-form>
        @csrf
        <div class="surface-header">
            <div>
                <h2>Informasi kegiatan</h2>
                <p>Kolom bertanda * perlu dilengkapi pada formulir pengajuan.</p>
            </div>
            <span class="table-count">Langkah 1 dari 1</span>
        </div>
        @if ($errors->any())
            <div class="notice-card" role="alert" data-booking-errors>
                <strong>Pengajuan belum dapat dikirim.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="surface-body page-content-stack">
            <div class="field-grid">
                <div class="field field-full">
                    <label for="activity-name">Nama kegiatan <span class="required-mark text-red-600" aria-label="wajib diisi">*</span></label>
                    <input class="control" id="activity-name" name="activity_name" type="text" placeholder="Masukkan nama kegiatan" value="{{ old('activity_name') }}" required maxlength="120">
                </div>
                <div class="field">
                    <label for="activity-room">Pilihan ruangan <span class="required-mark text-red-600" aria-label="wajib diisi">*</span></label>
                    <select class="control-select" id="activity-room" name="room_id" required>
                        <option value="">Pilih ruangan</option>
                        @foreach ($rooms as $room)
                            <option value="{{ $room->id }}" data-room-name="{{ $room->name }}" @selected(old('room_id', request()->query('room_id')) == $room->id)>{{ $room->name }} · {{ $room->capacity }} orang</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="participant-count">Jumlah peserta <span class="required-mark text-red-600" aria-label="wajib diisi">*</span></label>
                    <input class="control" id="participant-count" name="participant_count" type="number" min="1" max="300" placeholder="Masukkan jumlah peserta" value="{{ old('participant_count') }}" required>
                </div>
                <div class="field">
                    <label for="start-date">Tanggal mulai <span class="required-mark text-red-600" aria-label="wajib diisi">*</span></label>
                    <input class="control" id="start-date" name="start_date" type="date" value="{{ old('start_date') }}" required>
                </div>
                <div class="field">
                    <label for="end-date">Tanggal selesai <span class="required-mark text-red-600" aria-label="wajib diisi">*</span></label>
                    <input class="control" id="end-date" name="end_date" type="date" value="{{ old('end_date', old('start_date')) }}" required>
                </div>
                <div class="field">
                    <label for="start-time">Waktu mulai <span class="required-mark text-red-600" aria-label="wajib diisi">*</span></label>
                    <input class="control" id="start-time" name="start_time" type="time" value="{{ old('start_time') }}" required>
                </div>
                <div class="field">
                    <label for="end-time">Waktu selesai <span class="required-mark text-red-600" aria-label="wajib diisi">*</span></label>
                    <input class="control" id="end-time" name="end_time" type="time" value="{{ old('end_time') }}" required>
                </div>
                <div class="field field-full">
                    <label for="activity-description">Deskripsi kegiatan <span class="required-mark text-red-600" aria-label="wajib diisi">*</span></label>
                    <textarea class="control-textarea" id="activity-description" name="activity_description" placeholder="Jelaskan tujuan dan rangkaian kegiatan." required maxlength="2000">{{ old('activity_description') }}</textarea>
                </div>
                <div class="field field-full">
                    <label for="applicant-note">Catatan tambahan</label>
                    <textarea class="control-textarea" id="applicant-note" name="applicant_note" placeholder="Tambahkan kebutuhan atau informasi lain (opsional)." maxlength="1000">{{ old('applicant_note') }}</textarea>
                </div>
                <div class="field field-full">
                    <label for="supporting-document">Dokumen pendukung <span class="required-mark text-red-600" aria-label="wajib diisi">*</span></label>
                    <input class="file-input" id="supporting-document" name="document" type="file" accept=".pdf,.doc,.docx" required data-file-input="#document-file-name">
                    <span class="field-hint" id="document-file-name">Format PDF atau Word.</span>
                </div>
            </div>

            <div class="notice-card">
            Jadwal dengan status Diterima tidak dapat dipilih. Beberapa pengajuan tetap dapat masuk antrean pada jadwal yang sama selama belum disetujui.
            </div>

            <div class="toolbar" style="justify-content:flex-end">
                <button class="btn-secondary" type="reset">Kosongkan</button>
                <button class="btn-primary" type="submit"><i class="bi bi-send" aria-hidden="true"></i> Kirim pengajuan</button>
            </div>
        </div>
    </form>
</section>
