<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use \Illuminate\Contracts\Encryption\DecryptException;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Controller\StallController;
use App\Http\Controllers\Controller\ShiftController;
use App\Http\Controllers\Employee\Beranda;
use App\Http\Controllers\Auth\ForgotPwController;
use App\Http\Controllers\Auth\ResetPwController;
use App\Http\Controllers\Auth\VerifyOtpController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Employee\EmployeesController;

// Route::get('/dashboard', [])->middleware(['auth:sanctum', 'checkRole:employee']);
Route::post('/login', LoginController::class);
Route::post('/forgot-pw', [ForgotPwController::class, 'kirimOtp']);
Route::post('/reset-password', [ResetPwController::class, 'reset']);
Route::post('/verify-otp', [VerifyOtpController::class, 'cekOtp']);
 
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return response()->json([
            'message' => 'Haiii',
            'user' => $request->user()
        ]);
    })->middleware('checkRole:employee,admin,super-admin');

    Route::fallback(function () {
        return response()->json([
            'status' => 'Not Found',
            'message' => 'Route tidak ditemukan.',
        ], 404);
    });

    Route::get('/image/{encryptedPath}', function($encryptedPath) {
        try {
            $decrypted = Crypt::decrypt($encryptedPath);
        }
        catch (\Illuminate\Contracts\Encryption\DecryptException $e){
            abort(404, 'File not found or invalid encryption.');
        }
        $decrypted = ltrim($decrypted, '/storage/');
        $decrypted = 'app/public/' . $decrypted;
        if (file_exists(storage_path($decrypted))) {
            return response()->file(storage_path($decrypted));
        }
        abort(404, 'File not found.');
    });

    Route::post('/register', RegisterController::class);
    Route::apiResource('Stall', StallController::class);
    Route::apiResource('Shift', ShiftController::class);
    Route::get('/beranda', [Beranda::class, 'index']);
    Route::post('/logout', [LogoutController::class, 'logout']);
    Route::get('/pegawai', [EmployeesController::class, 'index']);
    Route::get('/pegawai/{id}', [EmployeesController::class, 'show']);
});
