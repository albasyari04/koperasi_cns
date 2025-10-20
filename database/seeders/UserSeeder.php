<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@koperasi.com',
            'password' => Hash::make('password'),
            'phone' => '081234567890',
            'address' => 'Jl. Raya Koperasi No. 1, Jakarta',
            'birth_date' => '1980-01-01',
            'gender' => 'male',
            'profile_photo' => null,
            'is_active' => true,
        ]);

        // Attach admin role
        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole) {
            $admin->roles()->attach($adminRole);
        }

        // Create sample users
        $users = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'password' => Hash::make('password'),
                'phone' => '081234567891',
                'address' => 'Jl. Sudirman No. 10, Jakarta',
                'birth_date' => '1990-05-15',
                'gender' => 'male',
                'is_active' => true,
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'password' => Hash::make('password'),
                'phone' => '081234567892',
                'address' => 'Jl. Thamrin No. 20, Jakarta',
                'birth_date' => '1985-08-22',
                'gender' => 'female',
                'is_active' => true,
            ],
            [
                'name' => 'Bob Johnson',
                'email' => 'bob@example.com',
                'password' => Hash::make('password'),
                'phone' => '081234567893',
                'address' => 'Jl. Gatot Subroto No. 30, Jakarta',
                'birth_date' => '1975-12-10',
                'gender' => 'male',
                'is_active' => true,
            ],
        ];

        foreach ($users as $userData) {
            $user = User::create($userData);

            // Attach user role
            $userRole = Role::where('name', 'user')->first();
            if ($userRole) {
                $user->roles()->attach($userRole);
            }
        }
    }
}
