<?php

namespace Database\Seeders;

use App\Models\User;
use App\UserRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ManagerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $managers = [
            [
                'name' => 'Emily Rodriguez',
                'email' => 'emily.manager@tasky.com',
                'password' => Hash::make('manager123'),
                'role' => UserRole::MANAGER,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'David Thompson',
                'email' => 'david.manager@tasky.com',
                'password' => Hash::make('manager123'),
                'role' => UserRole::MANAGER,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Lisa Park',
                'email' => 'lisa.manager@tasky.com',
                'password' => Hash::make('manager123'),
                'role' => UserRole::MANAGER,
                'email_verified_at' => now(),
            ],
        ];

        foreach ($managers as $manager) {
            User::firstOrCreate(
                ['email' => $manager['email']],
                $manager
            );
        }
    }
}
