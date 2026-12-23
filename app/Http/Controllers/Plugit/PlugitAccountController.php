<?php

namespace App\Http\Controllers\Plugit;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PlugitAccountController extends Controller
{
    public function edit()
    {
        return view('pages.plugit.account', ['user' => Auth::user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        // Halaman login mengubah username ke huruf kecil, jadi disimpan huruf kecil juga
        $request->merge(['username' => strtolower(trim((string) $request->input('username')))]);

        $data = $request->validate([
            'username' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'current_password' => ['required', 'current_password'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, - dan _ (tanpa spasi).',
            'username.unique' => 'Username sudah dipakai.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah dipakai.',
            'current_password.required' => 'Password sekarang wajib diisi.',
            'current_password.current_password' => 'Password sekarang salah.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Ulangi password baru tidak sama.',
        ]);

        $user->username = $data['username'];
        $user->email = $data['email'];

        if (!empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();

        return redirect('/plugit/akun')->with('message', 'Akun berhasil diperbarui.');
    }
}
