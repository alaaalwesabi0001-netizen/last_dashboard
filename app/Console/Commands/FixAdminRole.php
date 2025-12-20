<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Role;

class FixAdminRole extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:fix';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix Admin user role assignment';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking Admin user...');
        
        // Get Admin role
        $adminRole = Role::where('name', 'Admin')->first();
        
        if (!$adminRole) {
            $this->error('Admin role not found! Creating it...');
            $adminRole = Role::create([
                'name' => 'Admin',
                'permissions' => 'all'
            ]);
            $this->info('Admin role created with ID: ' . $adminRole->id);
        } else {
            $this->info('Admin role found with ID: ' . $adminRole->id);
            $this->info('Permissions: ' . $adminRole->permissions);
        }
        
        // Find Admin user
        $admin = User::where('email', 'admin@admin.com')->first();
        
        if (!$admin) {
            $this->error('Admin user not found!');
            return 1;
        }
        
        $this->info('Admin user found:');
        $this->line('ID: ' . $admin->id);
        $this->line('Name: ' . $admin->name);
        $this->line('Email: ' . $admin->email);
        $this->line('Current Role ID: ' . ($admin->role_id ?? 'null'));
        
        // Fix role assignment
        if ($admin->role_id != $adminRole->id) {
            $admin->role_id = $adminRole->id;
            $admin->save();
            $this->info('✓ Admin role_id updated to: ' . $adminRole->id);
        } else {
            $this->info('✓ Admin role_id is already correct');
        }
        
        // Verify
        $admin->refresh();
        $admin->load('role');
        
        if ($admin->role) {
            $this->info('✓ Verification successful:');
            $this->line('  Role Name: ' . $admin->role->name);
            $this->line('  Permissions: ' . $admin->role->permissions);
            $this->line('  Is Admin: ' . ($admin->isAdmin() ? 'Yes' : 'No'));
        } else {
            $this->error('✗ Role relationship still null after fix!');
            return 1;
        }
        
        $this->info('');
        $this->info('Admin user is now properly configured!');
        
        return 0;
    }
}

