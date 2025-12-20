<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get roles
        $adminRole = Role::where('name', 'Admin')->first();
        $employeeRole = Role::where('name', 'Employee')->first();
        $userRole = Role::where('name', 'User')->first();
        
        // Create Admin user
        if ($adminRole) {
            User::firstOrCreate(
                ['email' => 'admin@admin.com'],
                [
                    'name' => 'مدير النظام',
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'role_id' => $adminRole->id,
                    'stats' => 1,
                ]
            );
        }
        
        // Create Employee user
        if ($employeeRole) {
            User::firstOrCreate(
                ['email' => 'employee@admin.com'],
                [
                    'name' => 'موظف',
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'role_id' => $employeeRole->id,
                    'stats' => 1,
                ]
            );
        }
        
        // Create Regular User
        if ($userRole) {
            User::firstOrCreate(
                ['email' => 'user@admin.com'],
                [
                    'name' => 'مستخدم عادي',
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'role_id' => $userRole->id,
                    'stats' => 1,
                ]
            );
        }
    }
}
