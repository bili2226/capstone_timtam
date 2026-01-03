<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showWelcome()
    {
        return view('welcome');
    }

    public function showAdminLogin()
    {
        return view('auth.login', ['targetRole' => 'admin']);
    }

    public function showGuestLogin()
    {
        return view('auth.login', ['targetRole' => 'guest']);
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required',
            'job_title' => 'nullable|string'
        ]);

        $user = \App\Models\User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role' => 'user', // Default sebagai Guest/User biasa
            'job_title' => $request->job_title
        ]);

        // Auth::login($user); // Remove auto-login

        return redirect()->route('login.guest')->with('login_success', 'Registrasi berhasil! Silakan login dengan akun Anda.');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        $loginType = $request->input('login_type'); // 'admin' or 'guest'

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Check consistency provided role vs actual user role
            // If logging in as admin, user must have 'admin' username (or role)
            // If logging in as guest, user must have 'user' role
            
            if ($loginType === 'admin') {
                if ($user->username !== 'admin' && $user->role !== 'admin') {
                    Auth::logout();
                    return back()->withErrors(['username' => 'Akun Anda bukan Admin. Silakan login sebagai Guest.']);
                }
            } else if ($loginType === 'guest') {
                if ($user->username === 'admin' || $user->role === 'admin') {
                    Auth::logout();
                    return back()->withErrors(['username' => 'Akun Admin harus login melalui tab Admin.']);
                }
            }

            $request->session()->regenerate();
            $message = 'Selamat datang ' . ($user->username === 'admin' ? 'Admin' : $user->name);
            
            return redirect()->intended(route('dashboard'))->with('login_success', $message);
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/'); // Redirect back to login page
    }
}
