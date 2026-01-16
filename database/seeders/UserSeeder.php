<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create roles if they don't exist
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $userRole = Role::firstOrCreate(['name' => 'User']);

        // Create permissions if they don't exist
        $uploadPermission = Permission::firstOrCreate(['name' => 'upload files']);
        $viewAllDataPermission = Permission::firstOrCreate(['name' => 'view all data']);

        // Assign permissions to roles
        $adminRole->givePermissionTo($uploadPermission);
        $adminRole->givePermissionTo($viewAllDataPermission);
        $userRole->givePermissionTo($uploadPermission);

        // Create admin user if it doesn't exist
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password'),
            ]
        );
        $admin->assignRole('Admin');

        // Create regular user if it doesn't exist
        $user = User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'User',
                'password' => bcrypt('password'),
            ]
        );
        $user->assignRole('User');
    }
}
