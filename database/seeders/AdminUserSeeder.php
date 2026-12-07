<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Buat akun default Admin dan Customer untuk pengujian login & role middleware.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@naturae.com'],
            [
                'name'     => 'Admin Naturae',
                'role'     => 'admin',
                'password' => Hash::make('password123'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'customer@naturae.com'],
            [
                'name'     => 'Customer Naturae',
                'role'     => 'customer',
                'password' => Hash::make('password123'),
            ]
        );
    }
}
