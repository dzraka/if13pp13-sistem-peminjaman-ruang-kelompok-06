<?php

use App\Models\User;
use App\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);
test('mahasiswa dapat login dan masuk ke dashboard mahasiswa', function () {
    $user = User::factory()->create([
        'email' => 'mahasiswa@example.com',
        'password' => 'password',
        'role' => UserRole::Mahasiswa->value,
    ]);

    $this->post(route('login.attempt'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('mahasiswa.dashboard'));

    $this->assertAuthenticatedAs($user);
});

test('admin dapat login dan masuk ke dashboard admin', function () {
    $user = User::factory()->create([
        'email' => 'admin@example.com',
        'password' => 'password',
        'role' => UserRole::Admin->value,
    ]);

    $this->post(route('login.attempt'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($user);
});

test('dashboard menampilkan data sesuai peran pengguna', function () {
    $mahasiswa = User::factory()->create([
        'name' => 'Mahasiswa Dashboard',
        'role' => UserRole::Mahasiswa->value,
    ]);
    $mahasiswaLain = User::factory()->create([
        'name' => 'Mahasiswa Lain',
        'role' => UserRole::Mahasiswa->value,
    ]);
    $admin = User::factory()->create([
        'role' => UserRole::Admin->value,
    ]);

    $roomId = DB::table('rooms')->insertGetId([
        'name' => 'Ruang A-201',
        'location' => 'kampus_a',
        'capacity' => 30,
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $createBooking = static function (User $user, string $activityName) use ($roomId): void {
        DB::table('bookings')->insert([
            'user_id' => $user->id,
            'room_id' => $roomId,
            'activity_name' => $activityName,
            'activity_description' => 'Kegiatan mahasiswa',
            'start_date' => '2026-11-25',
            'end_date' => '2026-11-25',
            'start_time' => '09:00:00',
            'end_time' => '12:00:00',
            'participant_count' => 20,
            'document_path' => 'documents/pengajuan.pdf',
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    };

    $createBooking($mahasiswa, 'Workshop milik saya');
    $createBooking($mahasiswaLain, 'Workshop milik mahasiswa lain');

    $this->actingAs($mahasiswa)
        ->get(route('mahasiswa.dashboard'))
        ->assertOk()
        ->assertSee('Workshop milik saya')
        ->assertDontSee('Workshop milik mahasiswa lain');

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Workshop milik saya')
        ->assertSee('Workshop milik mahasiswa lain');
});

test('halaman mahasiswa memiliki route mandiri sesuai menu yang dipilih', function () {
    $this->withoutVite();

    $student = User::factory()->create([
        'role' => UserRole::Mahasiswa->value,
    ]);

    $pages = [
        route('mahasiswa.dashboard') => ['dashboard', 'student-dashboard-title'],
        route('mahasiswa.peminjaman.create') => ['booking', 'booking-page-title'],
        route('mahasiswa.ruangan.index') => ['rooms', 'rooms-page-title'],
        route('mahasiswa.riwayat') => ['history', 'history-page-title'],
        route('mahasiswa.notifikasi') => ['notifications', 'notifications-title'],
    ];

    foreach ($pages as $url => [$page, $titleId]) {
        $this->actingAs($student)
            ->get($url)
            ->assertOk()
            ->assertViewHas('studentPage', $page)
            ->assertSee('id="'.$titleId.'"', false);
    }

    $this->actingAs($student)
        ->get(route('mahasiswa.dashboard'))
        ->assertOk()
        ->assertSee('Ingat sebelum mengirim.')
        ->assertDontSee('Langkah berikutnya');
});

test('daftar ruangan menampilkan kisi jadwal per jam untuk tanggal yang dipilih', function () {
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
    DB::table('bookings')->insert([
        'user_id' => $student->id,
        'room_id' => $roomId,
        'activity_name' => 'Seminar lintas hari',
        'activity_description' => 'Seminar berlangsung hingga hari berikutnya.',
        'start_date' => '2026-12-10',
        'end_date' => '2026-12-11',
        'start_time' => '22:00:00',
        'end_time' => '02:00:00',
        'participant_count' => 20,
        'document_path' => 'documents/seminar.pdf',
        'status' => 'approved',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->actingAs($student)
        ->get(route('mahasiswa.ruangan.index', ['date' => '2026-12-11']))
        ->assertOk()
        ->assertSee('value="2026-12-11"', false)
        ->assertSee('data-schedule-room="Ruang A-201"', false)
        ->assertSee('data-hour="6"', false)
        ->assertSee(route('mahasiswa.ruangan.kelas', ['room' => $roomId, 'date' => '2026-12-11']), false)
        ->assertDontSee('room-schedule-dialog')
        ->assertSee('"date_iso":"2026-12-10","date_end_iso":"2026-12-11"', false)
        ->assertSee('Ruang A-201');

    $this->actingAs($student)
        ->get(route('mahasiswa.ruangan.kelas', [
            'room' => $roomId,
            'date' => '2026-12-11',
            'hour' => 6,
        ]))
        ->assertOk()
        ->assertSee('id="room-classes-title"', false)
        ->assertSee('Seminar lintas hari')
        ->assertSee('00:00 - 02:00')
        ->assertSee('Dipinjam');
});

test('login ditolak jika kredensial salah', function () {
    $this->post(route('login.attempt'), [
        'email' => 'mahasiswa@example.com',
        'password' => 'pass',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('logout', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('logout'));

    $this->assertGuest();
});
