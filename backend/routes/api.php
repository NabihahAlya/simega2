<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;

Route::get('/user', function (Request $request) {
    return response()->json([
        'message' => 'Haiii',
        'user' => $request->user()
    ]);
})->middleware(['auth:sanctum', 'checkRole:employee,admin,super-admin']);

// Route::get('/dashboard', [])->middleware(['auth:sanctum', 'checkRole:employee']);

Route::post('/register', RegisterController::class);
Route::post('/login', LoginController::class);
Route::post('/', );

Route::fallback(function () {
    return response()->json([
        'status' => 'Not Found',
        'message' => 'Route tidak ditemukan.',
    ], 404);
});
