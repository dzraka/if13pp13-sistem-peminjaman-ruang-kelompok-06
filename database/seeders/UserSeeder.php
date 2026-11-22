<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@uisi.ac.id',
            'password' => 'password',
            'role' => 'admin',
            'nim' => null,
            'nip' => fake()->regexify('[0-9]{18}'),
            'department' => null,
        ]);

        User::factory()->create([
            'name' => 'mahasiswa',
            'email' => 'mahasiswa@student.uisi.ac.id',
            'password' => 'password',
            'role' => 'mahasiswa',
            'nim' => fake()->regexify('[0-9]{10}'),
            'nip' => null,
            'department' => 'informatika',
        ]);
    }
}
