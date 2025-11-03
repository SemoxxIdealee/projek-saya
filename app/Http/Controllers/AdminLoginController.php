<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.admin_login');
    }
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            if (Auth::user()->user_type == 'admin') {
                $request->session()->regenerate();
                return redirect()->intended('/admin/dashboard'); 
            } else {
                Auth::logout(); 
                return back()->withErrors([
                    'email' => 'Anda tidak memiliki hak akses admin.'
                ]);
            }
        }

        return back()->withErrors([
            'email' => 'Email atau Password salah.',
        ]);
    }
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}