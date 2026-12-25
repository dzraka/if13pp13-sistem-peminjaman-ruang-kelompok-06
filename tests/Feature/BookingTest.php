<?php

use App\Models\User;
use App\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('mahasiswa can submit a booking through the dashboard form', function () {
    $this->withoutVite();
    Storage::fake('local');

    $student = User::factory()->create([
        'role' => UserRole::Mahasiswa->value,
    ]);
    $roomId = DB::table('rooms')->insertGetId([
        'name' => 'Ruang A-201',
        'location' => 'kampus_a',
        'capacity' => 40,
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $response = $this->actingAs($student)->post(route('mahasiswa.peminjaman.store'), [
        'room_id' => $roomId,
        'activity_name' => 'Workshop Laravel',
        'activity_description' => 'Pelatihan pengembangan aplikasi.',
        'start_date' => '2026-12-10',
        'end_date' => '2026-12-10',
        'start_time' => '09:00',
        'end_time' => '12:00',
        'participant_count' => 20,
        'document' => UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf'),
    ]);

    $response->assertRedirect(route('mahasiswa.riwayat'));

    $booking = DB::table('bookings')->where('activity_name', 'Workshop Laravel')->first();

    expect($booking)->not->toBeNull()
        ->and($booking->user_id)->toBe($student->id)
        ->and($booking->room_id)->toBe($roomId)
        ->and($booking->status)->toBe('pending')
        ->and($booking->end_date)->toBe('2026-12-10');

    $this->assertDatabaseHas('status_histories', [
        'booking_id' => $booking->id,
        'changed_by' => $student->id,
        'prev_status' => null,
        'new_status' => 'pending',
    ]);

    Storage::disk('local')->assertExists($booking->document_path);
    $this->assertDatabaseHas('status_histories', [
        'booking_id' => $booking->id,
        'new_status' => 'pending',
    ]);

    $this->get(route('mahasiswa.riwayat'))
        ->assertOk()
        ->assertSee('Workshop Laravel');

    $this->get(route('mahasiswa.peminjaman.create'))
        ->assertOk()
        ->assertSee('name="room_id"', false)
        ->assertSee('name="end_date"', false)
        ->assertSee('Tanggal selesai')
        ->assertSee('value="'.$roomId.'" data-room-name="Ruang A-201"', false);
});

test('mahasiswa can submit a booking with a separate end date', function () {
    Storage::fake('local');

    $student = User::factory()->create([
        'role' => UserRole::Mahasiswa->value,
    ]);
    $roomId = DB::table('rooms')->insertGetId([
        'name' => 'Ruang A-201',
        'location' => 'kampus_a',
        'capacity' => 40,
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->actingAs($student)->post(route('mahasiswa.peminjaman.store'), [
        'room_id' => $roomId,
        'activity_name' => 'Seminar dua hari',
        'activity_description' => 'Seminar lintas hari.',
        'start_date' => '2026-12-10',
        'end_date' => '2026-12-11',
        'start_time' => '22:00',
        'end_time' => '02:00',
        'participant_count' => 20,
        'document' => UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf'),
    ])->assertRedirect(route('mahasiswa.riwayat'));

    $this->assertDatabaseHas('bookings', [
        'activity_name' => 'Seminar dua hari',
        'start_date' => '2026-12-10',
        'end_date' => '2026-12-11',
        'start_time' => '22:00',
        'end_time' => '02:00',
    ]);
});

test('invalid booking input returns to the form with validation errors', function () {
    $student = User::factory()->create([
        'role' => UserRole::Mahasiswa->value,
    ]);

    $response = $this->actingAs($student)->post(route('mahasiswa.peminjaman.store'), [
        'activity_name' => 'Workshop Laravel',
        'activity_description' => 'Pelatihan pengembangan aplikasi.',
        'start_date' => '2026-12-10',
        'end_date' => '2026-12-10',
        'start_time' => '09:00',
        'end_time' => '12:00',
        'participant_count' => 20,
    ]);

    $response->assertRedirect(route('mahasiswa.peminjaman.create'))
        ->assertSessionHasErrors(['room_id', 'document']);

    $this->assertDatabaseCount('bookings', 0);
});

test('cancelling a pending booking updates its status for the student and admin', function () {
    $this->withoutVite();

    $student = User::factory()->create([
        'role' => UserRole::Mahasiswa->value,
    ]);
    $admin = User::factory()->create([
        'role' => UserRole::Admin->value,
    ]);
    $roomId = DB::table('rooms')->insertGetId([
        'name' => 'Ruang A-201',
        'location' => 'kampus_a',
        'capacity' => 40,
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $bookingId = DB::table('bookings')->insertGetId([
        'user_id' => $student->id,
        'room_id' => $roomId,
        'activity_name' => 'Kuliah Tamu Informatika',
        'activity_description' => 'Kuliah tamu.',
        'start_date' => '2026-12-04',
        'end_date' => '2026-12-04',
        'start_time' => '07:30:00',
        'end_time' => '12:30:00',
        'participant_count' => 150,
        'document_path' => 'bookings/surat.pdf',
        'status' => 'pending',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->actingAs($student)
        ->delete(route('mahasiswa.peminjaman.destroy', $bookingId))
        ->assertRedirect(route('mahasiswa.riwayat'));

    $this->assertDatabaseHas('bookings', [
        'id' => $bookingId,
        'status' => 'cancelled',
    ]);
    $this->assertDatabaseHas('status_histories', [
        'booking_id' => $bookingId,
        'changed_by' => $student->id,
        'prev_status' => 'pending',
        'new_status' => 'cancelled',
    ]);

    $this->actingAs($student)
        ->get(route('mahasiswa.riwayat'))
        ->assertOk()
        ->assertSee('Dibatalkan');

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Kuliah Tamu Informatika')
        ->assertSee('Dibatalkan');
});

test('admin can download a booking document from private storage', function () {
    Storage::fake('local');
    Storage::disk('local')->put('bookings/surat.pdf', 'private booking document');

    $admin = User::factory()->create([
        'role' => UserRole::Admin->value,
    ]);
    $student = User::factory()->create([
        'role' => UserRole::Mahasiswa->value,
    ]);
    $roomId = DB::table('rooms')->insertGetId([
        'name' => 'Ruang A-201',
        'location' => 'kampus_a',
        'capacity' => 40,
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $bookingId = DB::table('bookings')->insertGetId([
        'user_id' => $student->id,
        'room_id' => $roomId,
        'activity_name' => 'Workshop Laravel',
        'activity_description' => 'Pelatihan pengembangan aplikasi.',
        'start_date' => '2026-12-10',
        'end_date' => '2026-12-10',
        'start_time' => '09:00:00',
        'end_time' => '12:00:00',
        'participant_count' => 20,
        'document_path' => 'bookings/surat.pdf',
        'status' => 'pending',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->actingAs($admin)
        ->get(route('admin.peminjaman.document', $bookingId))
        ->assertOk()
        ->assertDownload('surat.pdf');

    $documentResponse = $this->actingAs($student)
        ->get(route('mahasiswa.peminjaman.document', $bookingId))
        ->assertOk();

    expect($documentResponse->headers->get('content-disposition'))->toStartWith('inline');

    $otherStudent = User::factory()->create([
        'role' => UserRole::Mahasiswa->value,
    ]);

    $this->actingAs($otherStudent)
        ->get(route('mahasiswa.peminjaman.document', $bookingId))
        ->assertForbidden();
});

test('only the owner can cancel a pending booking', function () {
    $owner = User::factory()->create([
        'role' => UserRole::Mahasiswa->value,
    ]);
    $otherStudent = User::factory()->create([
        'role' => UserRole::Mahasiswa->value,
    ]);
    $roomId = DB::table('rooms')->insertGetId([
        'name' => 'Ruang A-201',
        'location' => 'kampus_a',
        'capacity' => 40,
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $bookingId = DB::table('bookings')->insertGetId([
        'user_id' => $owner->id,
        'room_id' => $roomId,
        'activity_name' => 'Workshop Laravel',
        'activity_description' => 'Pelatihan pengembangan aplikasi.',
        'start_date' => '2026-12-10',
        'end_date' => '2026-12-10',
        'start_time' => '09:00:00',
        'end_time' => '12:00:00',
        'participant_count' => 20,
        'document_path' => 'bookings/surat.pdf',
        'status' => 'pending',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->actingAs($otherStudent)
        ->delete(route('mahasiswa.peminjaman.destroy', $bookingId))
        ->assertNotFound();

    DB::table('bookings')->where('id', $bookingId)->update(['status' => 'approved']);

    $this->actingAs($owner)
        ->delete(route('mahasiswa.peminjaman.destroy', $bookingId))
        ->assertForbidden();

    $this->assertDatabaseHas('bookings', [
        'id' => $bookingId,
        'status' => 'approved',
    ]);
});

test('mahasiswa can list only their bookings with status summary and filters', function () {
    $student = User::factory()->create([
        'role' => UserRole::Mahasiswa->value,
    ]);
    $otherStudent = User::factory()->create([
        'role' => UserRole::Mahasiswa->value,
    ]);
    $roomId = DB::table('rooms')->insertGetId([
        'name' => 'Ruang A-201',
        'location' => 'kampus_a',
        'capacity' => 40,
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('bookings')->insert([
        [
            'user_id' => $student->id,
            'room_id' => $roomId,
            'activity_name' => 'Workshop Laravel',
            'activity_description' => 'Pelatihan pengembangan aplikasi.',
            'start_date' => '2026-12-10',
            'end_date' => '2026-12-10',
            'start_time' => '09:00:00',
            'end_time' => '12:00:00',
            'participant_count' => 20,
            'document_path' => 'bookings/surat.pdf',
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'user_id' => $student->id,
            'room_id' => $roomId,
            'activity_name' => 'Rapat Informatika',
            'activity_description' => 'Rapat program studi.',
            'start_date' => '2026-12-11',
            'end_date' => '2026-12-11',
            'start_time' => '13:00:00',
            'end_time' => '15:00:00',
            'participant_count' => 15,
            'document_path' => 'bookings/rapat.pdf',
            'status' => 'approved',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'user_id' => $otherStudent->id,
            'room_id' => $roomId,
            'activity_name' => 'Kegiatan Mahasiswa lain',
            'activity_description' => 'Tidak boleh ditampilkan.',
            'start_date' => '2026-12-12',
            'end_date' => '2026-12-12',
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'participant_count' => 10,
            'document_path' => 'bookings/private.pdf',
            'status' => 'rejected',
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);

    $this->actingAs($student)
        ->getJson(route('mahasiswa.peminjaman.index'))
        ->assertOk()
        ->assertJsonCount(2, 'bookings')
        ->assertJsonPath('summary.total', 2)
        ->assertJsonPath('summary.pending', 1)
        ->assertJsonPath('summary.approved', 1)
        ->assertJsonMissing(['activity_name' => 'Kegiatan Mahasiswa lain']);

    $this->actingAs($student)
        ->getJson(route('mahasiswa.peminjaman.index', [
            'status' => 'approved',
        ]))
        ->assertOk()
        ->assertJsonCount(1, 'bookings')
        ->assertJsonPath('bookings.0.activity_name', 'Rapat Informatika')
        ->assertJsonPath('bookings.0.status', 'approved');

    $this->actingAs($student)
        ->getJson(route('mahasiswa.peminjaman.index', [
            'search' => 'Workshop',
        ]))
        ->assertOk()
        ->assertJsonCount(1, 'bookings')
        ->assertJsonPath('bookings.0.activity_name', 'Workshop Laravel');
});

test('mahasiswa can view their booking detail and status history', function () {
    $this->withoutVite();

    $student = User::factory()->create([
        'role' => UserRole::Mahasiswa->value,
    ]);
    $otherStudent = User::factory()->create([
        'role' => UserRole::Mahasiswa->value,
    ]);
    $roomId = DB::table('rooms')->insertGetId([
        'name' => 'Ruang A-201',
        'location' => 'kampus_a',
        'capacity' => 40,
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $bookingId = DB::table('bookings')->insertGetId([
        'user_id' => $student->id,
        'room_id' => $roomId,
        'activity_name' => 'Workshop Laravel',
        'activity_description' => 'Pelatihan pengembangan aplikasi.',
        'start_date' => '2026-12-10',
        'end_date' => '2026-12-10',
        'start_time' => '09:00:00',
        'end_time' => '12:00:00',
        'participant_count' => 20,
        'document_path' => 'bookings/surat.pdf',
        'status' => 'pending',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('status_histories')->insert([
        'booking_id' => $bookingId,
        'changed_by' => $student->id,
        'prev_status' => null,
        'new_status' => 'pending',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->actingAs($student)
        ->get(route('mahasiswa.peminjaman.show', $bookingId))
        ->assertOk()
        ->assertSee('booking-detail-page', false)
        ->assertSee('booking-history-list', false)
        ->assertSee('booking-document-link', false)
        ->assertSee('Lihat dokumen pendukung')
        ->assertSee('Ajukan Peminjaman')
        ->assertSee('Daftar Ruangan')
        ->assertSee('Notifikasi')
        ->assertSee('class="btn-danger"', false)
        ->assertSee("return confirm('Batalkan pengajuan ini?')", false)
        ->assertSee('Gedung Kampus A');

    $this->actingAs($student)
        ->getJson(route('mahasiswa.peminjaman.show', $bookingId))
        ->assertOk()
        ->assertJson([
            'id' => $bookingId,
            'activity_name' => 'Workshop Laravel',
            'room' => [
                'name' => 'Ruang A-201',
                'capacity' => 40,
            ],
            'status' => 'pending',
        ]);

    $this->actingAs($student)
        ->getJson(route('mahasiswa.peminjaman.status-history', $bookingId))
        ->assertOk()
        ->assertJsonCount(1, 'histories')
        ->assertJsonPath('histories.0.previous_status', null)
        ->assertJsonPath('histories.0.new_status', 'pending');

    $this->actingAs($otherStudent)
        ->getJson(route('mahasiswa.peminjaman.show', $bookingId))
        ->assertForbidden();
});
