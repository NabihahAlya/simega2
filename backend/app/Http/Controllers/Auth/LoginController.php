<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:8',
        ]);

        if ($validator->fails()){
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors()
            ], 400);
        }

        $credendtials = ['email' => $request->email, 'password' => $request->password];

        try {
            if(!auth()->attempt($credendtials)) {
                return response()->json([
                    'status' => 'Failed',
                    'message' => 'Email atau Password salah!!!'
                ], 401);
            }

            $user = auth()->user();
            $token = $user->createToken('SiMEGA')->plainTextToken;

            return response()->json([
                'status' => 'success',
                'message' => 'Success LogIn',
                'token' => $token,
            ], 200);
        } catch (\Exception $e) {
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
