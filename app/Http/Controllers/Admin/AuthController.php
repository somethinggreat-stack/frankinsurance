<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if ($request->session()->get('admin_authenticated')) {
            return redirect()->route('admin.dashboard');
        }

        return view('dashboard.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $key = 'admin-login:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 6)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors([
                'email' => "Too many attempts. Please try again in {$seconds} seconds.",
            ])->onlyInput('email');
        }

        $expectedEmail = (string) config('frank.admin_email');
        $expectedPass  = (string) config('frank.admin_password');

        $emailOk = hash_equals(strtolower($expectedEmail), strtolower(trim($request->input('email'))));
        $passOk  = $expectedPass !== '' && hash_equals($expectedPass, (string) $request->input('password'));

        if (! $emailOk || ! $passOk) {
            RateLimiter::hit($key, 900); // 15-minute decay
            return back()->withErrors([
                'email' => 'Those credentials do not match our records.',
            ])->onlyInput('email');
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        $request->session()->put('admin_authenticated', true);
        $request->session()->put('admin_email', $expectedEmail);

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['admin_authenticated', 'admin_email']);
        $request->session()->regenerate();

        return redirect()->route('admin.login');
    }
}
