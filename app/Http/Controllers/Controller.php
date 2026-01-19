<?php

namespace App\Http\Controllers;

use App\Traits\LogsActivity;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests, LogsActivity;

    /**
     * Check if user can perform action based on route
     */
    protected function checkPermission($action, $routeName = null)
    {
        $user = auth()->user();
        
        if (!$user) {
            abort(403, 'يجب تسجيل الدخول أولاً');
        }

        // Admin has all permissions
        if ($user->isAdmin()) {
            return true;
        }

        // For requests, Employee has full access
        if ($routeName && str_contains($routeName, 'requests') && $user->isEmployee()) {
            return true;
        }

        // For other routes, Employee can only insert
        if ($user->isEmployee() && $action !== 'insert') {
            // Allow view for index and show
            if (in_array($action, ['view', 'index', 'show'])) {
                return true;
            }
            // Allow insert for create and store
            if (in_array($action, ['insert', 'create', 'store'])) {
                return true;
            }
            // Deny update and delete for non-request routes
            if (in_array($action, ['update', 'delete', 'edit', 'destroy'])) {
                abort(403, 'ليس لديك صلاحية لهذا الإجراء');
            }
        }

        // Regular users can only view
        if ($user->isRegularUser() && $action !== 'view') {
            abort(403, 'ليس لديك صلاحية لهذا الإجراء');
        }

        return true;
    }
}
