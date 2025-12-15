<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class TestSupplierSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Create supplier role if it doesn't exist
        $supplierRole = Role::firstOrCreate(['name' => 'supplier']);
        
        // Create test supplier user
        $supplier = User::firstOrCreate(
            ['email' => 'supplier@bloomfuture.com'],
            [
                'name' => 'Test Supplier',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        
        // Assign supplier role
        $supplier->assignRole('supplier');
    }
}
