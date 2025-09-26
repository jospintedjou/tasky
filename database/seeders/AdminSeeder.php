<?php

namespace Database\Seeders;

use App\Models\User;
use App\UserRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admins = [
            [
                'name' => 'System Admin',
                'email' => 'admin@tasky.com',
                'password' => Hash::make('admin123'),
                'role' => UserRole::ADMIN,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Sarah Johnson',
                'email' => 'sarah.admin@tasky.com', 
                'password' => Hash::make('admin123'),
                'role' => UserRole::ADMIN,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Michael Chen',
                'email' => 'michael.admin@tasky.com',
                'password' => Hash::make('admin123'), 
                'role' => UserRole::ADMIN,
                'email_verified_at' => now(),
            ],
        ];

        foreach ($admins as $admin) {
            User::firstOrCreate(
                ['email' => $admin['email']],
                $admin
            );
        }
    }
}
