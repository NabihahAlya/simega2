<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class LogoutController extends Controller
{
    /**
     * Log the user out (Invalidate the token).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function logout(Request $request)
    {
        // Berkat middleware 'auth:sanctum', kita bisa akses user yang terautentikasi
        // lalu kita panggil 'currentAccessToken()' untuk mendapatkan token
        // yang sedang dipakai untuk request ini, lalu kita hapus.
        $request->user()->currentAccessToken()->delete();

        // Kirim balasan sukses
        return response()->json([
            'message' => 'Logged out successfully'
        ], Response::HTTP_OK); // HTTP 200
    }

    // Anda mungkin punya fungsi login() atau register() di sini juga
    // public function login(Request $request) { ... }
}