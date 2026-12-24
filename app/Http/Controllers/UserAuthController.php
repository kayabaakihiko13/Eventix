<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

use App\Models\User;

class UserAuthController extends Controller
{
    public function showLogin(): View
    {
        return view('user.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::guard('web')->attempt([...$credentials, 'role' => 'user'], $remember)) {
            return back()
                ->withInput($request->only('username', 'remember'))
                ->withErrors(['username' => 'Username atau password salah.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function showRegister():View{
        return view('user.auth.register');
    }
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'firstname' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'username' => ['required', 'string', 'max:255', 'alpha_dash'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (User::where('username', $validated['username'])->exists()) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['username' => 'Username sudah dipakai. Coba salah satu saran di bawah.'])
                ->with('username_suggestions', $this->suggestUsernames($validated['username']));
        }

        $user = User::create([
            'firstname' => $validated['firstname'],
            'lastname' => $validated['lastname'],
            'email' => $validated['email'],
            'username' => $validated['username'],
            'password' => $validated['password'],
            'role' => 'user',
        ]);

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        $user->sendEmailVerificationNotification();

        return redirect()->route('verification.notice');
    }

    private function suggestUsernames(string $username): array
    {
        $base = substr($username, 0, 240);

        $candidates = [
            $base.'1',
            $base.'123',
            $base.'_'.date('Y'),
            $base.'_'.random_int(10, 99),
            $base.'_'.random_int(100, 999),
        ];

        $existing = User::whereIn('username', $candidates)->pluck('username')->all();
        $available = array_values(array_diff($candidates, $existing));

        return array_slice(array_unique($available), 0, 3);
    }
}
