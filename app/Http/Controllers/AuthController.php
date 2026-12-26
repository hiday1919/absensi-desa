<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'admin'
                ? redirect('/admin')
                : redirect('/absen');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'     => 'required|email',
            'password'  => 'required',
            'device_id' => 'required|string',
        ]);

        if (!Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->withInput();
        }

        $user = Auth::user();

        // Logika Kunci HP khusus akun Pegawai
        if ($user->role === 'pegawai') {
            if (is_null($user->device_id)) {
                $user->update(['device_id' => $request->device_id]);
            } elseif ($user->device_id !== $request->device_id) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Akun ini sudah terkunci di HP lain. Hubungi Admin Desa untuk reset perangkat.'
                ]);
            }
        }

        $request->session()->regenerate();

        return $user->role === 'admin'
            ? redirect('/admin')
            : redirect('/absen');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}