<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Exception;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (auth()->check()) {
            return redirect()->route('inventory.index');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Layer 1: Input validation — stops empty/malformed data before it hits the DB
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        try {
            // Layer 2: Auth check — wrong password / user not found
            if (!auth()->attempt($credentials)) {
                return back()
                    ->withErrors(['email' => 'Invalid email or password.'])
                    ->withInput();
            }

            $request->session()->regenerate();

            return redirect()->route('inventory.index')
                ->with('success', 'Welcome back! You are now logged in.');

        } catch (Exception $e) {
            // Layer 3: Unexpected error (e.g. DB down during auth query)
            Log::error('Login failed unexpectedly', [
                'email'   => $request->email,
                'error'   => $e->getMessage(),
            ]);

            return back()
                ->withErrors(['email' => 'Something went wrong. Please try again.'])
                ->withInput();
        }
    }

    public function logout(Request $request)
    {
        try {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        } catch (Exception $e) {
            Log::warning('Logout error', ['error' => $e->getMessage()]);
        }

        return redirect()->route('login');
    }
}
