<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Crypt;

// Controller
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Controller\StallController;
use App\Http\Controllers\Controller\ShiftController;
use App\Http\Controllers\Employee\Beranda;
use App\Http\Controllers\Employee\EmployeesController;
use App\Http\Controllers\Auth\ForgotPwController;
use App\Http\Controllers\Auth\ResetPwController;
use App\Http\Controllers\Auth\VerifyOtpController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Admin\AdminPayrollController;
use App\Http\Controllers\Employee\EmployeePayrollController;

// =======================
// AUTH ROUTES
// =======================
Route::post('/login', LoginController::class);
Route::post('/register', RegisterController::class);
Route::post('/forgot-pw', [ForgotPwController::class, 'kirimOtp']);
Route::post('/reset-password', [ResetPwController::class, 'reset']);
Route::post('/verify-otp', [VerifyOtpController::class, 'cekOtp']);

// =======================
// ROUTES BUTUH LOGIN
// =======================
Route::middleware(['auth:sanctum'])->group(function () {

    // INFO USER
    Route::get('/user', function (Request $request) {
        return response()->json([
            'message' => 'Haiii',
            'user' => $request->user()
        ]);
    })->middleware('checkRole:employee,admin,super-admin');

    Route::prefix('admin/payroll')
    ->middleware(['auth:sanctum','checkRole:admin,super-admin'])
    ->group(function () {

        // Tambah data gaji
        Route::post('/', [AdminPayrollController::class, 'store']);

        // List semua payroll berdasarkan tahun & bulan
        Route::get('/{year}/{month}', [AdminPayrollController::class, 'indexByYearMonth'])
            ->whereNumber('year')
            ->whereNumber('month');

        // Detail payroll satu pegawai
        Route::get('/detail/{employee_id}/{year}/{month}', [AdminPayrollController::class, 'detail'])
            ->whereNumber('employee_id')
            ->whereNumber('year')
            ->whereNumber('month');
    });


    // =======================
    // EMPLOYEE PAYROLL ROUTES
    // =======================
    Route::prefix('employee/payroll')
        ->middleware('checkRole:employee')
        ->group(function () {

            // List payroll milik pegawai berdasarkan tahun (Januari-Desember)
            Route::get('/{year}', [EmployeePayrollController::class, 'listByYear'])
                ->whereNumber('year');

            // Detail payroll milik pegawai pada bulan tertentu
            Route::get('/detail/{year}/{month}', [EmployeePayrollController::class, 'detail'])
                ->whereNumber('year')
                ->whereNumber('month');
        });

    // =======================
    // RESOURCE LAINNYA
    // =======================
    Route::get('/image/{encryptedPath}', function($encryptedPath) {
        try {
            $decrypted = Crypt::decrypt($encryptedPath);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e){
            abort(404, 'File not found or invalid encryption.');
        }
        $decrypted = ltrim($decrypted, '/storage/');
        $decrypted = 'app/public/' . $decrypted;
        if (file_exists(storage_path($decrypted))) {
            return response()->file(storage_path($decrypted));
        }
        abort(404, 'File not found.');
    });

    Route::apiResource('Stall', StallController::class);
    Route::apiResource('Shift', ShiftController::class);
    Route::get('/beranda', [Beranda::class, 'index']);
    Route::post('/logout', [LogoutController::class, 'logout']);
    Route::get('/pegawai', [EmployeesController::class, 'index']);
    Route::get('/pegawai/{id}', [EmployeesController::class, 'show']);
});

// =======================
// FALLBACK ROUTE
// =======================
Route::fallback(function () {
    return response()->json([
        'status' => 'Not Found',
        'message' => 'Route tidak ditemukan.'
    ], 404);    
});
