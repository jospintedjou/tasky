<?php

namespace Database\Seeders;

use App\Models\User;
use App\UserRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'John Doe',
                'email' => 'john.user@tasky.com',
                'password' => Hash::make('user123'),
                'role' => UserRole::USER,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane.user@tasky.com',
                'password' => Hash::make('user123'),
                'role' => UserRole::USER,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Alex Wilson',
                'email' => 'alex.user@tasky.com',
                'password' => Hash::make('user123'),
                'role' => UserRole::USER,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Maria Garcia',
                'email' => 'maria.user@tasky.com',
                'password' => Hash::make('user123'),
                'role' => UserRole::USER,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Chris Brown',
                'email' => 'chris.user@tasky.com',
                'password' => Hash::make('user123'),
                'role' => UserRole::USER,
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
