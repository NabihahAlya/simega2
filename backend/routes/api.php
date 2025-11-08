<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use \Illuminate\Contracts\Encryption\DecryptException;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Controller\StallController;
use App\Http\Controllers\Controller\ShiftController;
use App\Http\Controllers\Employee\Beranda;

Route::get('/user', function (Request $request) {
    return response()->json([
        'message' => 'Haiii',
        'user' => $request->user()
    ]);
})->middleware(['auth:sanctum', 'checkRole:employee,admin,super-admin']);

// Route::get('/dashboard', [])->middleware(['auth:sanctum', 'checkRole:employee']);

Route::post('/register', RegisterController::class);
Route::post('/login', LoginController::class);
Route::apiResource('/Stall', StallController::class);
Route::apiResource('/Shift', ShiftController::class);
Route::get('/beranda', [Beranda::class, 'index']);

Route::get('/image/{encryptedPath}', function($encryptedPath) {
    try {
            $decrypted = Crypt::decrypt($encryptedPath);
    } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
        abort(404, 'File not found or invalid encryption.');
    }

    $decrypted = ltrim($decrypted, '/storage/');
    $decrypted = 'app/public/' . $decrypted;

    if (file_exists(storage_path($decrypted))) {
        return response()->file(storage_path($decrypted));
    }
    abort(404, 'File not found.');
});

Route::fallback(function () {
    return response()->json([
        'status' => 'Not Found',
        'message' => 'Route tidak ditemukan.',
    ], 404);
});
