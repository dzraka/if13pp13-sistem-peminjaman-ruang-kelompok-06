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

    $response->assertRedirect(route('mahasiswa.dashboard').'#history');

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

    $this->get(route('mahasiswa.dashboard'))
        ->assertOk()
        ->assertSee('Workshop Laravel')
        ->assertSee('name="room_id"', false)
        ->assertSee('value="'.$roomId.'" data-room-name="Ruang A-201"', false);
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

    $response->assertRedirect(route('mahasiswa.dashboard').'#booking')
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
        ->assertRedirect(route('mahasiswa.dashboard').'#history');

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
        ->get(route('mahasiswa.dashboard'))
        ->assertOk()
        ->assertSee('Dibatalkan')
        ->assertSee('Status: Dibatalkan');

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

    $this->actingAs($student)
        ->get(route('mahasiswa.peminjaman.document', $bookingId))
        ->assertOk()
        ->assertDownload('surat.pdf');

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

test('booking rejects overlapping schedule and over capacity participants', function () {
    $student = User::factory()->create([
        'role' => UserRole::Mahasiswa->value,
    ]);
    $roomId = DB::table('rooms')->insertGetId([
        'name' => 'Ruang A-201',
        'location' => 'kampus_a',
        'capacity' => 30,
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('bookings')->insert([
        'user_id' => $student->id,
        'room_id' => $roomId,
        'activity_name' => 'Kegiatan awal',
        'activity_description' => 'Kegiatan yang sudah mengisi jadwal.',
        'start_date' => '2026-12-21',
        'end_date' => '2026-12-21',
        'start_time' => '09:00:00',
        'end_time' => '12:00:00',
        'participant_count' => 20,
        'document_path' => 'bookings/surat.pdf',
        'status' => 'approved',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    Storage::fake('local');

    $this->actingAs($student)->post(route('mahasiswa.peminjaman.store'), [
        'room_id' => $roomId,
        'activity_name' => 'Kegiatan bentrok',
        'activity_description' => 'Mencoba meminta jadwal bentrok.',
        'start_date' => '2026-12-21',
        'end_date' => '2026-12-21',
        'start_time' => '10:00',
        'end_time' => '13:00',
        'participant_count' => 31,
        'document' => UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf'),
    ])->assertRedirect(route('mahasiswa.dashboard').'#booking')
        ->assertSessionHasErrors(['participant_count', 'start_time']);

    $this->assertDatabaseCount('bookings', 1);
});

test('room availability endpoint reports booked schedule', function () {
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

    DB::table('bookings')->insert([
        'user_id' => $student->id,
        'room_id' => $roomId,
        'activity_name' => 'Workshop',
        'activity_description' => 'Workshop harian.',
        'start_date' => '2026-12-21',
        'end_date' => '2026-12-21',
        'start_time' => '09:00:00',
        'end_time' => '12:00:00',
        'participant_count' => 20,
        'document_path' => 'bookings/surat.pdf',
        'status' => 'approved',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->actingAs($student)
        ->getJson(route('mahasiswa.ruangan.availability', [
            'room' => $roomId,
            'date' => '2026-12-21',
            'start_time' => '10:00',
            'end_time' => '11:00',
        ]))
        ->assertOk()
        ->assertJson([
            'room_id' => $roomId,
            'date' => '2026-12-21',
            'status' => 'booked',
        ]);
});

test('admin approval rejects overlapping pending bookings', function () {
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

    $approvedId = DB::table('bookings')->insertGetId([
        'user_id' => $student->id,
        'room_id' => $roomId,
        'activity_name' => 'Pengajuan yang disetujui',
        'activity_description' => 'Pengajuan pertama.',
        'start_date' => '2026-12-21',
        'end_date' => '2026-12-21',
        'start_time' => '09:00:00',
        'end_time' => '12:00:00',
        'participant_count' => 20,
        'document_path' => 'bookings/surat.pdf',
        'status' => 'pending',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $conflictingId = DB::table('bookings')->insertGetId([
        'user_id' => $student->id,
        'room_id' => $roomId,
        'activity_name' => 'Pengajuan bentrok',
        'activity_description' => 'Pengajuan kedua.',
        'start_date' => '2026-12-21',
        'end_date' => '2026-12-21',
        'start_time' => '10:00:00',
        'end_time' => '11:00:00',
        'participant_count' => 10,
        'document_path' => 'bookings/surat.pdf',
        'status' => 'pending',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->actingAs($admin)
        ->put(route('admin.peminjaman.status', $approvedId), [
            'status' => 'approved',
        ])
        ->assertRedirect(route('admin.dashboard').'#review');

    $this->assertDatabaseHas('bookings', [
        'id' => $approvedId,
        'status' => 'approved',
    ]);
    $this->assertDatabaseHas('bookings', [
        'id' => $conflictingId,
        'status' => 'rejected',
    ]);
});

test('mahasiswa can open room routes and see database rooms', function () {
    $this->withoutVite();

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

    $this->actingAs($student)
        ->get(route('mahasiswa.ruangan.index'))
        ->assertOk()
        ->assertViewIs('ruangan.index')
        ->assertSee('Ruang A-201');

    $this->actingAs($student)
        ->get(route('mahasiswa.ruangan.detail', $roomId))
        ->assertOk()
        ->assertViewIs('ruangan.show')
        ->assertSee('Ruang A-201')
        ->assertSee('40 orang');
});

test('admin and mahasiswa see the same room catalog view', function () {
    $this->withoutVite();

    $admin = User::factory()->create([
        'role' => UserRole::Admin->value,
    ]);
    $student = User::factory()->create([
        'role' => UserRole::Mahasiswa->value,
    ]);
    $roomId = DB::table('rooms')->insertGetId([
        'name' => 'Ruang Bersama',
        'location' => 'kampus_a',
        'capacity' => 35,
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->actingAs($admin)
        ->get(route('admin.ruangan.index'))
        ->assertOk()
        ->assertViewIs('ruangan.index')
        ->assertSee('Ruang Bersama');

    $this->actingAs($student)
        ->get(route('mahasiswa.ruangan.index'))
        ->assertOk()
        ->assertViewIs('ruangan.index')
        ->assertSee('Ruang Bersama');

    $this->actingAs($admin)
        ->get(route('admin.ruangan.detail', $roomId))
        ->assertOk()
        ->assertViewIs('ruangan.show')
        ->assertSee('Ruang Bersama');

    $this->actingAs($student)
        ->get(route('mahasiswa.ruangan.detail', $roomId))
        ->assertOk()
        ->assertViewIs('ruangan.show')
        ->assertSee('Ruang Bersama');
});
