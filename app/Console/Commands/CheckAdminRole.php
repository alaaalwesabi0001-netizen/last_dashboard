<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Role;

class CheckAdminRole extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check Admin user role and permissions';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $admin = User::where('email', 'admin@admin.com')->first();
        
        if (!$admin) {
            $this->error('Admin user not found!');
            return 1;
        }

        $this->info('Admin User Found:');
        $this->line('ID: ' . $admin->id);
        $this->line('Name: ' . $admin->name);
        $this->line('Email: ' . $admin->email);
        $this->line('Role ID: ' . $admin->role_id);
        
        $admin->load('role');
        
        if ($admin->role) {
            $this->line('Role Name: ' . $admin->role->name);
            $this->line('Permissions: ' . $admin->role->permissions);
            $this->line('Is Admin (method): ' . ($admin->isAdmin() ? 'Yes' : 'No'));
            $this->line('Role permissions === "all": ' . ($admin->role->permissions === 'all' ? 'Yes' : 'No'));
        } else {
            $this->error('Role is null!');
            
            // Check if role exists
            $adminRole = Role::where('name', 'Admin')->first();
            if ($adminRole) {
                $this->info('Admin role exists in database with ID: ' . $adminRole->id);
                $this->info('Admin role permissions: ' . $adminRole->permissions);
                $this->question('Should we update the admin user role_id?');
            } else {
                $this->error('Admin role does not exist in database!');
            }
        }
        
        return 0;
    }
}

