<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($credentials)) {
            return back()->with('error', 'Email atau password salah!');
        }

        $request->session()->regenerate();

        $user = Auth::user();

        return $user->role === 'admin'
            ? redirect('/dashboard')
            : redirect('/kasir');
    }
}
