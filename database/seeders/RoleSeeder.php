<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin Role
        $adminRole = Role::create([
            'name' => 'admin',
            'display_name' => 'Administrator',
            'description' => 'Administrator dengan akses penuh ke semua fitur',
            'is_system' => true,
        ]);

        // Create User Role
        $userRole = Role::create([
            'name' => 'user',
            'display_name' => 'Anggota',
            'description' => 'Anggota koperasi dengan akses terbatas',
            'is_system' => true,
        ]);

        // Get all permissions
        $allPermissions = Permission::all();

        // Admin gets all permissions
        $adminRole->permissions()->attach($allPermissions->pluck('id'));

        // User gets limited permissions
        $userPermissions = Permission::whereIn('name', [
            'view_anggota',
            'create_anggota',
            'edit_anggota',
            'view_simpanan',
            'create_simpanan',
            'view_pinjaman',
            'create_pinjaman',
            'view_transaksi',
            'view_laporan',
        ])->get();

        $userRole->permissions()->attach($userPermissions->pluck('id'));
    }
}
