<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Models\OtpCode;     
use App\Mail\SendOtpMail;    
use App\Models\User;         
use Carbon\Carbon;           

class ForgotPwController extends Controller
{
    public function kirimOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
            ], 422);
        }
        $otp = rand(1000, 9999);
        $email = $request->email;
        OtpCode::where('email', $email)->delete(); 
        OtpCode::create([
            'email' => $email,
            'otp' => $otp,
            'expires_at' => Carbon::now()->addMinutes(1), 
        ]);

        try {
            Mail::to($email)->send(new SendOtpMail((string)$otp));

            return response()->json([
                'status' => 'success',
                'message' => 'OTP berhasil dikirim ke email Anda.',
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengirim email OTP: ' . $e->getMessage(),
            ], 500);
        }
    }
}