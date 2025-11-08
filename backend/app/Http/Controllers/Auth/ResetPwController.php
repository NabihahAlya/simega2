<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Models\OtpCode;
use App\Models\User;
use Carbon\Carbon;

class ResetPwController extends Controller
{
    public function reset(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|string|min:4|max:4',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $kodeOtp = OtpCode::where('email', $request->email)->first();

        if (!$kodeOtp || $kodeOtp->otp != $request->otp) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kode OTP tidak valid.',
            ], 401);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['message' => 'User tidak ditemukan.'], 404);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        $kodeOtp->delete(); 

        return response()->json([
            'status' => 'success',
            'message' => 'Password berhasil direset. Silakan login.',
        ], 200);
    }
}