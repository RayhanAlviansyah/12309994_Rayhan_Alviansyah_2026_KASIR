<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLoginForm()
    {
        // Pastikan nama view sesuai dengan file blade kamu (misal: resources/views/auth/login.blade.php)
        return view('login'); 
    }

    // Proses autentikasi login
public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Karena dashboard sama, langsung arahkan ke route 'dashboard'
            return redirect()->intended('/dashboard');
        }

        return back()->with('error', 'Email atau password salah. Silakan coba lagi.');
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login');
    }
}