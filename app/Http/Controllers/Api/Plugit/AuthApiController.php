<?php

namespace App\Http\Controllers\Api\Plugit;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AuthApiController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'username' => 'required|string|min:3|max:50|alpha_dash|unique:users,username',
            'email' => 'nullable|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
                'data' => null,
            ], 422);
        }

        $plainToken = Str::random(60);

        $user = User::create([
            'name' => $request->input('name'),
            'username' => strtolower($request->input('username')),
            'email' => $request->input('email') ?: null,
            'role' => 'player',
            'password' => $request->input('password'),
            'api_token' => hash('sha256', $plainToken),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Registrasi akun pemain berhasil',
            'data' => [
                'token' => $plainToken,
                'user' => $this->formatUser($user),
            ],
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $loginInput = $request->input('login')
            ?? $request->input('username')
            ?? $request->input('email');

        $validator = Validator::make([
            'login' => $loginInput,
            'password' => $request->input('password'),
        ], [
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Username/email dan password wajib diisi.',
                'errors' => $validator->errors(),
                'data' => null,
            ], 422);
        }

        $normalized = strtolower((string) $loginInput);
        $user = User::where('username', $normalized)
            ->orWhere('email', $loginInput)
            ->first();

        if (!$user || !Hash::check((string) $request->input('password'), $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Username/email atau password salah.',
                'data' => null,
            ], 401);
        }

        $plainToken = Str::random(60);
        $user->update(['api_token' => hash('sha256', $plainToken)]);

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'data' => [
                'token' => $plainToken,
                'user' => $this->formatUser($user),
            ],
        ], 200);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user();
        $progress = $user->progress()
            ->with('gameCase:id,case_code,title')
            ->orderByDesc('played_at')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data profil pemain berhasil diambil',
            'data' => [
                'user' => $this->formatUser($user),
                'progress' => $progress,
            ],
        ], 200);
    }

    /**
     * PUT/PATCH /api/plugit/me
     * Pemain mengubah namanya sendiri.
     */
    public function update(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
                'data' => null,
            ], 422);
        }

        $user = $request->user();
        $user->update(['name' => trim($request->input('name'))]);

        return response()->json([
            'success' => true,
            'message' => 'Nama pemain berhasil diubah',
            'data' => ['user' => $this->formatUser($user)],
        ], 200);
    }

    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->update(['api_token' => null]);

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil',
            'data' => null,
        ], 200);
    }

    /**
     * POST /api/plugit/quick-register
     * Pemain cukup mengisi nama. Username dan password dibuat otomatis,
     * dan game menyimpan token di HP.
     */
    public function quickRegister(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
                'data' => null,
            ], 422);
        }

        $plainToken = Str::random(60);

        $user = User::create([
            'name' => trim($request->input('name')),
            'username' => 'pemain_' . Str::lower(Str::random(8)),
            'email' => null,
            'role' => 'player',
            'password' => Str::random(32),
            'api_token' => hash('sha256', $plainToken),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Akun pemain berhasil dibuat',
            'data' => [
                'token' => $plainToken,
                'user' => $this->formatUser($user),
            ],
        ], 201);
    }

    private function formatUser(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'role' => $user->role,
        ];
    }
}
