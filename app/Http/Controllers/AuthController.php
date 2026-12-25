<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function logout(Request $request): RedirectResponse
    {
        if (auth('crew')->check()) {
            Auth::guard('crew')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('crew.login');
        }

        $isAdmin = auth('web')->user()?->isAdmin();

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($isAdmin ? 'admin.login' : 'login');
    }
}
