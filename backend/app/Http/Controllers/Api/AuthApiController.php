<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthApiController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = User::where('username', $data['username'])
            ->orWhere('email', $data['username'])
            ->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Username atau password salah.',
                'data' => null,
            ], 401);
        }

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil.',
            'data' => [
                'token' => $user->createToken('mobile')->plainTextToken,
                'token_type' => 'Bearer',
                'user' => $this->dataUser($user),
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        // Mencabut (revoke) HANYA token yang dipakai pada request ini.
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil. Token dicabut.',
            'data' => null,
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Profil pengguna aktif.',
            'data' => $this->dataUser($request->user()),
        ]);
    }

    private function dataUser(User $user): array
    {
        $user->loadMissing('perangkatDaerah');

        return [
            'id' => $user->id,
            'name' => $user->name,
            'username' => $user->username,
            'peran' => $user->peran,
            'perangkat_daerah' => $user->perangkatDaerah
                ? ['id' => $user->perangkatDaerah->id, 'nama' => $user->perangkatDaerah->nama]
                : null,
        ];
    }
}