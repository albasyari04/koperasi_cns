<?php

namespace Database\Factories;

use App\Models\Transaksi;
use App\Models\KategoriTransaksi;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaksi>
 */
class TransaksiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $jenis = fake()->randomElement(['pemasukan', 'pengeluaran']);
        $prefix = $jenis === 'pemasukan' ? 'IN-' : 'OUT-';

        return [
            'kode_transaksi' => $prefix . date('Ymd') . '-' . str_pad(fake()->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'kategori_transaksi_id' => KategoriTransaksi::factory(),
            'jenis' => $jenis,
            'jumlah' => fake()->numberBetween(10000, 10000000),
            'tanggal' => fake()->dateTimeBetween('-2 years', 'now'),
            'keterangan' => fake()->sentence(),
            'dokumen' => fake()->boolean(30) ? 'dokumen_' . fake()->word() . '.pdf' : null,
            'user_id' => User::factory(),
            'status' => fake()->randomElement(['pending', 'disetujui']),
            'approved_by' => fake()->boolean(80) ? fake()->numberBetween(1, 10) : null,
            'approved_at' => fake()->boolean(80) ? fake()->dateTimeBetween('-2 years', 'now') : null,
            'metode_bayar' => fake()->randomElement(['tunai', 'transfer', 'cek', 'debit', 'kredit']),
            'penerima' => fake()->boolean(70) ? fake()->name() : null,
        ];
    }

    /**
     * Indicate that the transaksi is disetujui.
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
     * Indicate that the transaksi is pending.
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
     * Create a pemasukan transaksi.
     */
    public function pemasukan(): static
    {
        return $this->state(fn (array $attributes) => [
            'jenis' => 'pemasukan',
            'kode_transaksi' => 'IN-' . date('Ymd') . '-' . str_pad(fake()->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'kategori_transaksi_id' => KategoriTransaksi::factory()->pemasukan(),
        ]);
    }

    /**
     * Create a pengeluaran transaksi.
     */
    public function pengeluaran(): static
    {
        return $this->state(fn (array $attributes) => [
            'jenis' => 'pengeluaran',
            'kode_transaksi' => 'OUT-' . date('Ymd') . '-' . str_pad(fake()->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'kategori_transaksi_id' => KategoriTransaksi::factory()->pengeluaran(),
        ]);
    }
}
