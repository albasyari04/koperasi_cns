<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // User Management
            [
                'name' => 'view_users',
                'display_name' => 'Lihat Pengguna',
                'description' => 'Melihat daftar pengguna',
                'group' => 'users',
                'is_system' => true,
            ],
            [
                'name' => 'create_users',
                'display_name' => 'Buat Pengguna',
                'description' => 'Membuat pengguna baru',
                'group' => 'users',
                'is_system' => true,
            ],
            [
                'name' => 'edit_users',
                'display_name' => 'Edit Pengguna',
                'description' => 'Mengedit data pengguna',
                'group' => 'users',
                'is_system' => true,
            ],
            [
                'name' => 'delete_users',
                'display_name' => 'Hapus Pengguna',
                'description' => 'Menghapus pengguna',
                'group' => 'users',
                'is_system' => true,
            ],

            // Anggota Management
            [
                'name' => 'view_anggota',
                'display_name' => 'Lihat Anggota',
                'description' => 'Melihat daftar anggota',
                'group' => 'anggota',
                'is_system' => true,
            ],
            [
                'name' => 'create_anggota',
                'display_name' => 'Buat Anggota',
                'description' => 'Membuat anggota baru',
                'group' => 'anggota',
                'is_system' => true,
            ],
            [
                'name' => 'edit_anggota',
                'display_name' => 'Edit Anggota',
                'description' => 'Mengedit data anggota',
                'group' => 'anggota',
                'is_system' => true,
            ],
            [
                'name' => 'delete_anggota',
                'display_name' => 'Hapus Anggota',
                'description' => 'Menghapus anggota',
                'group' => 'anggota',
                'is_system' => true,
            ],

            // Simpanan Management
            [
                'name' => 'view_simpanan',
                'display_name' => 'Lihat Simpanan',
                'description' => 'Melihat daftar simpanan',
                'group' => 'simpanan',
                'is_system' => true,
            ],
            [
                'name' => 'create_simpanan',
                'display_name' => 'Buat Simpanan',
                'description' => 'Membuat simpanan baru',
                'group' => 'simpanan',
                'is_system' => true,
            ],
            [
                'name' => 'edit_simpanan',
                'display_name' => 'Edit Simpanan',
                'description' => 'Mengedit data simpanan',
                'group' => 'simpanan',
                'is_system' => true,
            ],
            [
                'name' => 'approve_simpanan',
                'display_name' => 'Setujui Simpanan',
                'description' => 'Menyetujui simpanan',
                'group' => 'simpanan',
                'is_system' => true,
            ],

            // Pinjaman Management
            [
                'name' => 'view_pinjaman',
                'display_name' => 'Lihat Pinjaman',
                'description' => 'Melihat daftar pinjaman',
                'group' => 'pinjaman',
                'is_system' => true,
            ],
            [
                'name' => 'create_pinjaman',
                'display_name' => 'Buat Pinjaman',
                'description' => 'Membuat pinjaman baru',
                'group' => 'pinjaman',
                'is_system' => true,
            ],
            [
                'name' => 'edit_pinjaman',
                'display_name' => 'Edit Pinjaman',
                'description' => 'Mengedit data pinjaman',
                'group' => 'pinjaman',
                'is_system' => true,
            ],
            [
                'name' => 'approve_pinjaman',
                'display_name' => 'Setujui Pinjaman',
                'description' => 'Menyetujui pinjaman',
                'group' => 'pinjaman',
                'is_system' => true,
            ],

            // Transaksi Management
            [
                'name' => 'view_transaksi',
                'display_name' => 'Lihat Transaksi',
                'description' => 'Melihat daftar transaksi',
                'group' => 'transaksi',
                'is_system' => true,
            ],
            [
                'name' => 'create_transaksi',
                'display_name' => 'Buat Transaksi',
                'description' => 'Membuat transaksi baru',
                'group' => 'transaksi',
                'is_system' => true,
            ],
            [
                'name' => 'edit_transaksi',
                'display_name' => 'Edit Transaksi',
                'description' => 'Mengedit data transaksi',
                'group' => 'transaksi',
                'is_system' => true,
            ],
            [
                'name' => 'approve_transaksi',
                'display_name' => 'Setujui Transaksi',
                'description' => 'Menyetujui transaksi',
                'group' => 'transaksi',
                'is_system' => true,
            ],

            // Laporan
            [
                'name' => 'view_laporan',
                'display_name' => 'Lihat Laporan',
                'description' => 'Melihat laporan keuangan',
                'group' => 'laporan',
                'is_system' => true,
            ],
            [
                'name' => 'export_laporan',
                'display_name' => 'Ekspor Laporan',
                'description' => 'Mengekspor laporan',
                'group' => 'laporan',
                'is_system' => true,
            ],

            // Pengaturan
            [
                'name' => 'view_pengaturan',
                'display_name' => 'Lihat Pengaturan',
                'description' => 'Melihat pengaturan sistem',
                'group' => 'pengaturan',
                'is_system' => true,
            ],
            [
                'name' => 'edit_pengaturan',
                'display_name' => 'Edit Pengaturan',
                'description' => 'Mengedit pengaturan sistem',
                'group' => 'pengaturan',
                'is_system' => true,
            ],

            // Backup
            [
                'name' => 'view_backup',
                'display_name' => 'Lihat Backup',
                'description' => 'Melihat daftar backup',
                'group' => 'backup',
                'is_system' => true,
            ],
            [
                'name' => 'create_backup',
                'display_name' => 'Buat Backup',
                'description' => 'Membuat backup database',
                'group' => 'backup',
                'is_system' => true,
            ],
            [
                'name' => 'restore_backup',
                'display_name' => 'Restore Backup',
                'description' => 'Merestore backup database',
                'group' => 'backup',
                'is_system' => true,
            ],
        ];

        foreach ($permissions as $permission) {
            Permission::create($permission);
        }
    }
}
