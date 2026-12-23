<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DefaultUsersSeeder extends Seeder
{
    public function run(): void
    {
        $adminConfig = config('mary.default_users.admin', [
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $userConfig = config('mary.default_users.user', [
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'password' => 'password',
        ]);

        $adminRole = config('mary.roles.admin', 'admin');
        $userRole = config('mary.roles.user', 'user');

        // Create admin user
        $admin = User::firstOrCreate(
            ['email' => $adminConfig['email']],
            [
                'name' => $adminConfig['name'],
                'password' => Hash::make($adminConfig['password']),
                'email_verified_at' => now(),
                'previously_verified' => true,
            ]
        );
        $admin->assignRole($adminRole);

        // Create regular user
        $user = User::firstOrCreate(
            ['email' => $userConfig['email']],
            [
                'name' => $userConfig['name'],
                'password' => Hash::make($userConfig['password']),
                'email_verified_at' => now(),
                'previously_verified' => true,
            ]
        );
        $user->assignRole($userRole);
    }
}
