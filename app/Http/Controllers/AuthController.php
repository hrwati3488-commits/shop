<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(Request $r)
    {
        $r->validate([
            'name' => 'required|string|max:255',
            'nim' => 'required|string|unique:users,nim',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $r->name,
            'nim' => $r->nim,
            'password' => Hash::make($r->password),
            'role' => 'user',
        ]);

        return redirect('/login')->with('success', 'Register berhasil, silakan login');
    }

    public function login(Request $r)
    {
        $r->validate([
            'nim' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt([
            'nim' => $r->nim,
            'password' => $r->password,
        ])) {
            $r->session()->regenerate();

            return match (auth()->user()->role) {
                'superadmin' => redirect('/superadmin'),
                'admin' => redirect('/admin'),
                default => redirect('/'),
            };
        }

        return back()->with('error', 'NIM atau password salah');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect('/login');
    }
}
