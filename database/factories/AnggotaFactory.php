<?php

namespace Database\Factories;

use App\Models\Anggota;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Anggota>
 */
class AnggotaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'kode_anggota' => 'AGT-' . date('Ymd') . '-' . str_pad(fake()->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'nik' => fake()->numerify('################'),
            'tempat_lahir' => fake()->city(),
            'tanggal_lahir' => fake()->dateTimeBetween('-60 years', '-18 years'),
            'status_perkawinan' => fake()->randomElement(['belum_menikah', 'menikah', 'cerai']),
            'pekerjaan' => fake()->jobTitle(),
            'alamat_ktp' => fake()->address(),
            'alamat_domisili' => fake()->boolean(70) ? fake()->address() : null,
            'nama_ibu_kandung' => fake()->name('female'),
            'referensi' => fake()->boolean(50) ? fake()->name() : null,
            'status_anggota' => fake()->randomElement(['aktif', 'non-aktif', 'diblokir']),
            'tanggal_daftar' => fake()->dateTimeBetween('-2 years', 'now'),
            'catatan' => fake()->boolean(30) ? fake()->sentence() : null,
        ];
    }

    /**
     * Indicate that the anggota is aktif.
     */
    public function aktif(): static
    {
        return $this->state(fn (array $attributes) => [
            'status_anggota' => 'aktif',
        ]);
    }

    /**
     * Indicate that the anggota is non-aktif.
     */
    public function nonAktif(): static
    {
        return $this->state(fn (array $attributes) => [
            'status_anggota' => 'non-aktif',
        ]);
    }
}
