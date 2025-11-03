<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:8',
            'confirm_password' => 'required|same:password',
            'role' => 'required'
        ]);

        if ($validator->fails()){
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi data gagal',
                'erors' => $validator->errors()
            ], 400);
        }

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'role' => $request->role,
                'password' => bcrypt($request->password)
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'User berhasil dibuat!',
                'user' => $user
            ], 201);

        } catch (\Exception $e) {
            if ($e->getCode() == 23000) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Email sudah terdaftar pada sistem. Gunakan email lain!.'
                ], 400);
            }

            if ($e->getCode() === "01000") {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Failed Role'
                ], 400);
            }

            if ($e->getCode() == 2002 or $e->getCode() == 1049) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Database tidak tersedia',
                ], 500);
            }

            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat menyimpan data user.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
