<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\OtpCode;
use Carbon\Carbon;

class VerifyOtpController extends Controller
{
    public function cekOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'otp' => 'required|string|min:4|max:4',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $validator->errors()->first()], 422);
        }

        $kodeOtp = OtpCode::where('email', $request->email)->first();

        if (!$kodeOtp) {
            return response()->json(['status' => 'error', 'message' => 'Kode OTP tidak valid.'], 404);
        }

        if ($kodeOtp->otp != $request->otp) {
            return response()->json(['status' => 'error', 'message' => 'Kode OTP tidak valid.'], 401);
        }

        if ($kodeOtp->expires_at < Carbon::now()) {
            $kodeOtp->delete();
            return response()->json(['status' => 'error', 'message' => 'Kode OTP sudah kadaluwarsa. Silakan minta ulang.'], 410);
        }

        return response()->json(['status' => 'success', 'message' => 'Verifikasi OTP berhasil.'], 200);
    }
}