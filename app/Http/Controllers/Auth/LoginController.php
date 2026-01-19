<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle a login request.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->filled('remember');

        if (Auth::attempt($credentials, $remember)) {
            // Check if user is active
            if (!Auth::user()->stats) {
                Auth::logout();
                throw ValidationException::withMessages([
                    'email' => [__('حسابك غير مفعّل. يرجى الاتصال بالمسؤول.')],
                ]);
            }

            $request->session()->regenerate();
            
            // Log login activity
            $this->logActivity('login', 'تم تسجيل الدخول بنجاح', Auth::id());
            
            return redirect()->intended(route('dashboard'));
        }

        throw ValidationException::withMessages([
            'email' => [__('The provided credentials do not match our records.')],
        ]);
    }

    /**
     * Handle a logout request.
     */
    public function logout(Request $request)
    {
        $userId = Auth::id();
        
        // Log logout activity before logout
        if ($userId) {
            $this->logActivity('logout', 'تم تسجيل الخروج', $userId);
        }
        
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}

