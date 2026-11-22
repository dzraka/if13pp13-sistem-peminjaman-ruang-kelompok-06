<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $roles = ['admin', 'mahasiswa'];
        $role = fake()->randomElement($roles);

        $departements = [
            'magister_manajemen', 'akuntansi', 'ekonomi_syariah', 'manajemen',
            'manajemen_rekayasa', 'teknik_kimia','teknik_logistik', 'teknologi_industri_pertanian',
            'desain_komunikasi_visual', 'informatika', 'sistem_informasi'
        ];
        $departement = fake()->randomElement($departements);

        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => $role,
            'nim' => $role === 'mahasiswa' ? fake()->regexify('[0-9]{10}') : null,
            'nip' => $role === 'admin' ? fake()->regexify('[0-9]{18}') : null,
            'department' => $role === 'mahasiswa' ? $departement : null,
            'remember_token' => Str::random(10),
        ];
    }
}
