<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash; // PENTING: Untuk cek password

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Cari User berdasarkan Email
        $user = User::where('email', $request->email)->first();

        // 3. Cek Password
        // Jika user tidak ketemu ATAU password salah
        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Login gagal! Email atau password salah.'
            ], 401);
        }

        // 4. Jika Benar, Cetak Token
        // 'sekolah-token' adalah nama tokennya (bebas)
        $token = $user->createToken('sekolah-token')->plainTextToken;

        // 5. Kembalikan Token ke Postman
        return response()->json([
            'message' => 'Login sukses',
            'user' => $user,
            'token' => $token
        ], 200);
    }
}