<?php

namespace App\Http\Controllers\Plugit;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PlugitAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect('/plugit');
        }

        return view('pages.plugit.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ], [
            'login.required' => 'Username atau email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $login = trim((string) $request->input('login'));
        $user = User::where('username', strtolower($login))
            ->orWhere('email', $login)
            ->first();

        if (!$user || !Hash::check((string) $request->input('password'), $user->password)) {
            return back()
                ->withInput($request->only('login'))
                ->with('error', 'Username/email atau password salah.');
        }

        if (!$user->isAdmin()) {
            return back()
                ->withInput($request->only('login'))
                ->with('error', 'Akun ini bukan akun admin. Hanya admin yang dapat mengakses panel web.');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect('/plugit')->with('message', 'Selamat datang, ' . $user->name . '!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/plugit/login')->with('message', 'Anda telah logout dari panel admin.');
    }
}
