<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Role;

class UpdateUsersRoles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:update-roles';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update users roles if they are missing';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $adminRole = Role::where('name', 'Admin')->first();
        $employeeRole = Role::where('name', 'Employee')->first();
        $userRole = Role::where('name', 'User')->first();

        if (!$adminRole || !$employeeRole || !$userRole) {
            $this->error('Roles not found. Please run RoleSeeder first.');
            return 1;
        }

        // Update admin user
        $admin = User::where('email', 'admin@admin.com')->first();
        if ($admin && !$admin->role_id) {
            $admin->update(['role_id' => $adminRole->id]);
            $this->info('Updated admin user role');
        }

        // Update employee user
        $employee = User::where('email', 'employee@admin.com')->first();
        if ($employee && !$employee->role_id) {
            $employee->update(['role_id' => $employeeRole->id]);
            $this->info('Updated employee user role');
        }

        // Update regular user
        $user = User::where('email', 'user@admin.com')->first();
        if ($user && !$user->role_id) {
            $user->update(['role_id' => $userRole->id]);
            $this->info('Updated regular user role');
        }

        $this->info('All users updated successfully!');
        return 0;
    }
}
