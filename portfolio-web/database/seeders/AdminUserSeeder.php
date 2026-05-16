<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed admin user untuk login ke admin panel.
     * Credentials: admin@portfolio.com / password123
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@portfolio.com'],
            [
                'name' => 'Admin Portfolio',
                'email' => 'admin@portfolio.com',
                'password' => Hash::make('password123'),
            ]
        );
    }
}
