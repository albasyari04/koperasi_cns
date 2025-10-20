<?php

namespace Database\Seeders;

use App\Models\KategoriTransaksi;
use Illuminate\Database\Seeder;

class KategoriTransaksiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoriPemasukan = [
            [
                'nama_kategori' => 'Simpanan Pokok',
                'jenis' => 'pemasukan',
                'deskripsi' => 'Pemasukan dari simpanan pokok anggota',
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Simpanan Wajib',
                'jenis' => 'pemasukan',
                'deskripsi' => 'Pemasukan dari simpanan wajib anggota',
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Simpanan Sukarela',
                'jenis' => 'pemasukan',
                'deskripsi' => 'Pemasukan dari simpanan sukarela anggota',
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Angsuran Pinjaman',
                'jenis' => 'pemasukan',
                'deskripsi' => 'Pemasukan dari angsuran pinjaman anggota',
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Bunga Pinjaman',
                'jenis' => 'pemasukan',
                'deskripsi' => 'Pemasukan dari bunga pinjaman',
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Donasi',
                'jenis' => 'pemasukan',
                'deskripsi' => 'Pemasukan dari donasi',
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Pendapatan Lain',
                'jenis' => 'pemasukan',
                'deskripsi' => 'Pemasukan dari sumber lain',
                'is_active' => true,
            ],
        ];

        $kategoriPengeluaran = [
            [
                'nama_kategori' => 'Pinjaman Anggota',
                'jenis' => 'pengeluaran',
                'deskripsi' => 'Pengeluaran untuk pinjaman anggota',
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Operasional Kantor',
                'jenis' => 'pengeluaran',
                'deskripsi' => 'Pengeluaran untuk operasional kantor',
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Gaji Karyawan',
                'jenis' => 'pengeluaran',
                'deskripsi' => 'Pengeluaran untuk gaji karyawan',
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Listrik & Air',
                'jenis' => 'pengeluaran',
                'deskripsi' => 'Pengeluaran untuk utilitas listrik dan air',
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Pemeliharaan',
                'jenis' => 'pengeluaran',
                'deskripsi' => 'Pengeluaran untuk pemeliharaan aset',
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Promosi & Marketing',
                'jenis' => 'pengeluaran',
                'deskripsi' => 'Pengeluaran untuk promosi dan marketing',
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Administrasi',
                'jenis' => 'pengeluaran',
                'deskripsi' => 'Pengeluaran untuk administrasi',
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Pengeluaran Lain',
                'jenis' => 'pengeluaran',
                'deskripsi' => 'Pengeluaran untuk keperluan lain',
                'is_active' => true,
            ],
        ];

        // Insert pemasukan categories
        foreach ($kategoriPemasukan as $kategori) {
            KategoriTransaksi::create($kategori);
        }

        // Insert pengeluaran categories
        foreach ($kategoriPengeluaran as $kategori) {
            KategoriTransaksi::create($kategori);
        }
    }
}
