<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Flash success message for the welcome popup
            // Logic: "Selamat datang Username" or "Selamat Datang Admin" (if username is admin)
            $user = Auth::user();
            $message = 'Selamat datang ' . ($user->username === 'admin' ? 'Admin' : $user->name);
            
            return redirect()->intended(route('dashboard'))->with('login_success', $message);
        }

        return back()->withErrors([
            'username' => 'The provided credentials do not match our records.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
