<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles if they don't exist
        $adminRole = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $customerRole = Role::firstOrCreate([
            'name' => 'customer',
            'guard_name' => 'web',
        ]);

        $supplierRole = Role::firstOrCreate([
            'name' => 'supplier',
            'guard_name' => 'web',
        ]);

        // Create or update an initial admin user with known credentials
        $adminEmail = env('ADMIN_EMAIL', 'admin@example.com');
        $adminPassword = env('ADMIN_PASSWORD', 'password');

        $admin = User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'Administrator',
                // Will be hashed by cast if not hashed already; Hash::make makes intent explicit
                'password' => Hash::make($adminPassword),
                'email_verified_at' => now(),
            ]
        );

        // Ensure the admin role is assigned
        if (!$admin->hasRole($adminRole)) {
            $admin->assignRole($adminRole);
        }

        // Ensure any existing users without a role become customers
        User::whereDoesntHave('roles')->get()->each(function (User $user) use ($customerRole) {
            $user->assignRole($customerRole);
        });
    }
}
