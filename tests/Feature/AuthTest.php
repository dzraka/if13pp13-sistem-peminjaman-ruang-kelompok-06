<?php

use App\Models\User;
use App\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

test('halaman utama mengarahkan pengguna ke halaman login', function () {
    $this->get('/')
        ->assertRedirect(route('login'));
});

test('halaman utama menampilkan dashboard pengguna yang sudah login sesuai peran', function () {
    $admin = User::factory()->create([
        'role' => UserRole::Admin->value,
    ]);
    $mahasiswa = User::factory()->create([
        'role' => UserRole::Mahasiswa->value,
    ]);

    $this->withoutVite();

    $this->actingAs($admin)
        ->get('/')
        ->assertOk()
        ->assertViewIs('dashboard')
        ->assertViewHas('dashboardBookings', []);

    $this->actingAs($mahasiswa)
        ->get('/')
        ->assertOk()
        ->assertViewIs('dashboard')
        ->assertViewHas('dashboardBookings', []);
});

test('halaman login menampilkan form yang sesuai dengan backend', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertViewIs('auth.Login')
        ->assertSee(route('login.attempt'))
        ->assertSee('name="email"', false)
        ->assertSee('name="password"', false)
        ->assertSee('name="_token"', false);
});

test('mahasiswa dapat login dan masuk ke dashboard mahasiswa', function () {
    $user = User::factory()->create([
        'email' => 'mahasiswa@example.com',
        'password' => 'password',
        'role' => UserRole::Mahasiswa->value,
    ]);

    $this->post(route('login.attempt'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('home'));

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
    ])->assertRedirect(route('home'));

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
