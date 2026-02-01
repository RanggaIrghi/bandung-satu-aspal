<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function login_admin() {
        return view('auth/login',[
            "title" => "Login | Bandung Satu Aspal"
        ]);
    }

    public function authenticate(Request $request) {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        if(Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'username' => 'Username atau password salah, coba lagi.',
        ])->onlyInput('username');
    }

    public function dashboard() {
        return view('auth/dashboard', [
            "title" => "Dashboard | Bandung Satu Aspal"
        ]);
    }

    public function logout(Request $request) {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login-admin');
    }
}
