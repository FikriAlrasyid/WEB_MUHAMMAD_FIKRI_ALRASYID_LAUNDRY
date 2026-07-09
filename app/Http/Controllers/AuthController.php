<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole();
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            \App\Helpers\LogHelper::write('login', 'auth', Auth::id(), 'Pengguna berhasil masuk ke sistem.');
            
            return $this->redirectBasedOnRole()->with('success', 'Selamat datang kembali, ' . Auth::user()->name . '!');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        \App\Helpers\LogHelper::write('logout', 'auth', Auth::id(), 'Pengguna keluar dari sistem.');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }

    protected function redirectBasedOnRole()
    {
        $role = Auth::user()->role;
        if ($role === 'admin') {
            return redirect()->route('customers.index');
        } elseif ($role === 'operator') {
            return redirect()->route('transactions.index');
        } elseif ($role === 'pimpinan') {
            return redirect()->route('reports.index');
        }
        Auth::logout();
        return redirect()->route('login')->withErrors(['email' => 'Role akun tidak valid.']);
    }
}
