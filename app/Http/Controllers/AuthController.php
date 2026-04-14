<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // Tampilkan halaman login
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.beranda.index');
        }
        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username harus diisi',
            'password.required' => 'Password harus diisi',
        ]);

        // Debug: Cek user di database
        $user = User::where('username', $credentials['username'])
                    ->orWhere('email', $credentials['username'])
                    ->first();

        if (!$user) {
            return back()->withErrors([
                'username' => 'User tidak ditemukan di database',
            ])->onlyInput('username');
        }

        // Debug: Cek password
        if (!Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors([
                'username' => 'Password tidak sesuai. Hash password: ' . substr($user->password, 0, 20) . '...',
            ])->onlyInput('username');
        }

        // Jika user ditemukan dan password benar, lakukan login
        Auth::login($user, $request->remember);
        $request->session()->regenerate();
        
        return redirect()->route('admin.beranda.index')->with('success', 'Login berhasil!');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Logout berhasil!');
    }
}