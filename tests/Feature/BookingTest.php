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
        ->get(route('admin.bookings.document', $bookingId))
        ->assertOk()
        ->assertDownload('surat.pdf');

    $this->actingAs($student)
        ->get(route('admin.bookings.document', $bookingId))
        ->assertForbidden();
});
