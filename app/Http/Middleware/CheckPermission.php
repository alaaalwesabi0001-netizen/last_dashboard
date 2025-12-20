<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $permissions): Response
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Always load role relationship - force reload to ensure we have latest data
        $user->load('role');

        // If role is still null but role_id exists, refresh the user model
        if (!$user->role && $user->role_id) {
            $user = $user->fresh(['role']);
        }

        // Admin has all permissions - ALWAYS allow (check this FIRST before anything else)
        // Check multiple ways to ensure Admin passes:
        // 1. Direct role permissions check
        if ($user->role && $user->role->permissions === 'all') {
            return $next($request);
        }

        // 2. Check using isAdmin method
        if ($user->isAdmin()) {
            return $next($request);
        }

        // 3. Check by role name as fallback
        if ($user->role && strtolower($user->role->name) === 'admin') {
            return $next($request);
        }

        // 4. Fallback: if admin account exists without role assignment, still allow
        if (!$user->role && in_array(strtolower($user->email), ['admin@admin.com', 'admin@example.com'])) {
            return $next($request);
        }

        // Parse multiple permissions (comma-separated)
        $allowedPermissions = explode(',', $permissions);
        $allowedPermissions = array_map('trim', $allowedPermissions);

        // For requests routes, Employee has full access (all permissions)
        $routeName = $request->route() ? $request->route()->getName() : '';
        if (str_contains($routeName, 'requests') && $user->isEmployee()) {
            return $next($request);
        }

        // If Employee and the required permission is view, allow (view-only elsewhere)
        if ($user->isEmployee() && in_array('view', $allowedPermissions, true)) {
            return $next($request);
        }

        // Check if user has any of the allowed permissions
        $hasPermission = false;
        foreach ($allowedPermissions as $permission) {
            if ($user->hasPermission($permission)) {
                $hasPermission = true;
                break;
            }
        }

        if (!$hasPermission) {
            // Return JSON response for AJAX requests
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'ليس لديك صلاحية للوصول إلى هذه الصفحة'
                ], 403);
            }

            // For regular requests, redirect to dashboard with error message if no previous page
            $previousUrl = url()->previous();
            if ($previousUrl && $previousUrl !== $request->url() && $previousUrl !== url()->current()) {
                return redirect()->back()->with('error', 'ليس لديك صلاحية للوصول إلى هذه الصفحة');
            }
            
            return redirect()->route('dashboard')->with('error', 'ليس لديك صلاحية للوصول إلى هذه الصفحة');
        }

        return $next($request);
    }
}
