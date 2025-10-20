<?php

namespace Database\Factories;

use App\Models\Pinjaman;
use App\Models\Anggota;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pinjaman>
 */
class PinjamanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $jumlahPinjaman = fake()->numberBetween(1000000, 50000000);
        $bunga = fake()->numberBetween(5, 15);
        $tenor = fake()->numberBetween(6, 60);
        $bungaPerBulan = $bunga / 100;
        $totalBunga = $jumlahPinjaman * $bungaPerBulan * $tenor;
        $totalPinjaman = $jumlahPinjaman + $totalBunga;
        $angsuranPerBulan = $totalPinjaman / $tenor;

        return [
            'anggota_id' => Anggota::factory(),
            'kode_pinjaman' => 'PNJ-' . date('Ymd') . '-' . str_pad(fake()->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'jumlah_pinjaman' => $jumlahPinjaman,
            'bunga' => $bunga,
            'tenor' => $tenor,
            'angsuran_per_bulan' => $angsuranPerBulan,
            'total_pinjaman' => $totalPinjaman,
            'tujuan_pinjaman' => fake()->randomElement([
                'Modal usaha',
                'Pendidikan',
                'Kesehatan',
                'Rumah tangga',
                'Investasi',
                'Lainnya'
            ]),
            'status' => fake()->randomElement(['pengajuan', 'disetujui', 'aktif', 'lunas', 'ditolak']),
            'tanggal_pengajuan' => fake()->dateTimeBetween('-1 year', 'now'),
            'tanggal_disahkan' => fake()->boolean(70) ? fake()->dateTimeBetween('-1 year', 'now') : null,
            'tanggal_jatuh_tempo' => fake()->boolean(70) ? fake()->dateTimeBetween('now', '+2 years') : null,
            'disetujui_oleh' => fake()->boolean(70) ? fake()->numberBetween(1, 10) : null,
            'catatan_admin' => fake()->boolean(30) ? fake()->sentence() : null,
            'dokumen_pendukung' => fake()->boolean(50) ? 'dokumen_' . fake()->word() . '.pdf' : null,
            'penjamin' => fake()->name(),
            'kontak_penjamin' => fake()->phoneNumber(),
        ];
    }

    /**
     * Indicate that the pinjaman is disetujui.
     */
    public function disetujui(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'disetujui',
            'tanggal_disahkan' => fake()->dateTimeBetween('-6 months', 'now'),
            'tanggal_jatuh_tempo' => fake()->dateTimeBetween('now', '+2 years'),
            'disetujui_oleh' => fake()->numberBetween(1, 10),
        ]);
    }

    /**
     * Indicate that the pinjaman is aktif.
     */
    public function aktif(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'aktif',
            'tanggal_disahkan' => fake()->dateTimeBetween('-1 year', '-1 month'),
            'tanggal_jatuh_tempo' => fake()->dateTimeBetween('now', '+1 year'),
            'disetujui_oleh' => fake()->numberBetween(1, 10),
        ]);
    }

    /**
     * Indicate that the pinjaman is lunas.
     */
    public function lunas(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'lunas',
            'tanggal_disahkan' => fake()->dateTimeBetween('-2 years', '-6 months'),
            'tanggal_jatuh_tempo' => fake()->dateTimeBetween('-6 months', '-1 month'),
            'disetujui_oleh' => fake()->numberBetween(1, 10),
        ]);
    }
}
