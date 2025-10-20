<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            RoleSeeder::class,
            UserSeeder::class,
            KategoriTransaksiSeeder::class,
        ]);

        // Create additional sample data using factories
        \App\Models\User::factory(10)->create();
        \App\Models\Anggota::factory(20)->create();
        \App\Models\Simpanan::factory(50)->create();
        \App\Models\Pinjaman::factory(15)->create();
        \App\Models\Transaksi::factory(30)->create();
    }
}
