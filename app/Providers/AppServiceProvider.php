<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Blade directive for checking permissions
        Blade::if('can', function ($permission) {
            $user = auth()->user();
            if (!$user) {
                return false;
            }
            
            // Admin has all permissions
            if ($user->isAdmin()) {
                return true;
            }
            
            // For requests routes, Employee has full access
            if (request()->routeIs('requests.*') && $user->isEmployee()) {
                return true;
            }
            
            return $user->hasPermission($permission);
        });
    }
}
