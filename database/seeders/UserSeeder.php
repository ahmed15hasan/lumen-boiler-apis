<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get roles
        $adminRole = Role::where('slug', 'admin')->first();
        $managerRole = Role::where('slug', 'manager')->first();
        $userRole = Role::where('slug', 'user')->first();

        // Check if roles exist
        if (!$adminRole || !$managerRole || !$userRole) {
            $this->command->error('Roles not found! Please run ACLSeeder first.');
            return;
        }

        // Create Admin User
        $admin = User::updateOrCreate(
            ['email' => 'admin@containtrack.com'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('admin123'),
                'role_id' => $adminRole->id
            ]
        );

        // Create Manager User
        $manager = User::updateOrCreate(
            ['email' => 'manager@containtrack.com'],
            [
                'name' => 'Product Manager',
                'password' => Hash::make('manager123'),
                'role_id' => $managerRole->id
            ]
        );

        // Create Regular Users
        $users = [
            [
                'name' => 'John Doe',
                'email' => 'john@containtrack.com',
                'password' => Hash::make('user123'),
                'role_id' => $userRole->id
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@containtrack.com',
                'password' => Hash::make('user123'),
                'role_id' => $userRole->id
            ],
            [
                'name' => 'Bob Johnson',
                'email' => 'bob@containtrack.com',
                'password' => Hash::make('user123'),
                'role_id' => $userRole->id
            ]
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }

        $this->command->info('User seeder completed successfully!');
        $this->command->info('Created/Updated 5 users:');
        $this->command->info('  - Admin: admin@containtrack.com (password: admin123)');
        $this->command->info('  - Manager: manager@containtrack.com (password: manager123)');
        $this->command->info('  - 3 Regular Users (password: user123)');
    }
}
