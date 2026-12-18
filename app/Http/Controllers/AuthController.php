<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:50|unique:users,username',
            'password' => 'required|string|min:4',
        ]);

        User::create([
            'username' => $validated['username'],
            'name' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        return back()->with('success', 'Pendaftaran berhasil! Silakan login dengan akun baru Anda.');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return back()->with('success', 'Login berhasil! Selamat datang, ' . Auth::user()->username . '.');
        }

        return back()->with('error', 'Username atau password salah!');
    }

    public function adminLoginForm()
    {
        if (Auth::check() && in_array(Auth::user()->role, ['pemilik', 'penjaga'])) {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.admin-login');
    }

    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            if (!in_array(Auth::user()->role, ['pemilik', 'penjaga'])) {
                Auth::logout();
                return back()->with('error', 'Akun ini bukan akun Pemilik atau Penjaga!');
            }
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Username atau password salah!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'Berhasil keluar akun.');
    }
}
