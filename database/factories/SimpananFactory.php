<?php

namespace Database\Factories;

use App\Models\Simpanan;
use App\Models\Anggota;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Simpanan>
 */
class SimpananFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $jenisSimpanan = fake()->randomElement(['pokok', 'wajib', 'sukarela']);
        $jumlah = match($jenisSimpanan) {
            'pokok' => fake()->numberBetween(50000, 200000),
            'wajib' => fake()->numberBetween(25000, 100000),
            'sukarela' => fake()->numberBetween(10000, 500000),
        };

        return [
            'anggota_id' => Anggota::factory(),
            'jenis_simpanan' => $jenisSimpanan,
            'jumlah' => $jumlah,
            'tanggal' => fake()->dateTimeBetween('-2 years', 'now'),
            'kode_transaksi' => 'SMP-' . date('Ymd') . '-' . str_pad(fake()->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'status' => fake()->randomElement(['pending', 'disetujui']),
            'keterangan' => fake()->boolean(50) ? fake()->sentence() : null,
            'approved_by' => fake()->boolean(80) ? fake()->numberBetween(1, 10) : null,
            'approved_at' => fake()->boolean(80) ? fake()->dateTimeBetween('-2 years', 'now') : null,
            'metode_bayar' => fake()->randomElement(['tunai', 'transfer', 'cek']),
            'bukti_bayar' => fake()->boolean(60) ? 'bukti_' . fake()->word() . '.jpg' : null,
        ];
    }

    /**
     * Indicate that the simpanan is disetujui.
     */
    public function disetujui(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'disetujui',
            'approved_by' => fake()->numberBetween(1, 10),
            'approved_at' => fake()->dateTimeBetween('-2 years', 'now'),
        ]);
    }

    /**
     * Indicate that the simpanan is pending.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
            'approved_by' => null,
            'approved_at' => null,
        ]);
    }

    /**
     * Create a pokok simpanan.
     */
    public function pokok(): static
    {
        return $this->state(fn (array $attributes) => [
            'jenis_simpanan' => 'pokok',
            'jumlah' => fake()->numberBetween(50000, 200000),
        ]);
    }

    /**
     * Create a wajib simpanan.
     */
    public function wajib(): static
    {
        return $this->state(fn (array $attributes) => [
            'jenis_simpanan' => 'wajib',
            'jumlah' => fake()->numberBetween(25000, 100000),
        ]);
    }

    /**
     * Create a sukarela simpanan.
     */
    public function sukarela(): static
    {
        return $this->state(fn (array $attributes) => [
            'jenis_simpanan' => 'sukarela',
            'jumlah' => fake()->numberBetween(10000, 500000),
        ]);
    }
}
