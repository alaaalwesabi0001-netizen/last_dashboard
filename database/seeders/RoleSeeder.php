<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['id' => 1, 'name' => 'Admin', 'permissions' => 'all'],
            ['id' => 2, 'name' => 'User', 'permissions' => 'view'],
            ['id' => 3, 'name' => 'Employee', 'permissions' => 'insert'],
        ];

        foreach ($roles as $roleData) {
            Role::updateOrCreate(
                ['id' => $roleData['id']],
                $roleData
            );
        }
    }
}
