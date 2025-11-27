<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Crypt;

// Controller
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Controller\UserController;
use App\Http\Controllers\Controller\StallController;
use App\Http\Controllers\Controller\ShiftController;
use App\Http\Controllers\Employee\Beranda;
use App\Http\Controllers\Employee\EmployeesController;
use App\Http\Controllers\Auth\ForgotPwController;
use App\Http\Controllers\Auth\ResetPwController;
use App\Http\Controllers\Auth\VerifyOtpController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\PermissionController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Admin\AdminPayrollController;
use App\Http\Controllers\Employee\EmployeePayrollController;
use \App\Http\Controllers\ScheduleGeneratorController;

// =======================
// AUTH ROUTES
// =======================
Route::post('/login', LoginController::class);
Route::post('/register', RegisterController::class);
Route::post('/forgot-pw', [ForgotPwController::class, 'kirimOtp']);
Route::post('/reset-password', [ResetPwController::class, 'reset']);
Route::post('/verify-otp', [VerifyOtpController::class, 'cekOtp']);
Route::middleware('auth:sanctum')->get('/verify-token', function (Request $request) {
    return response()->json(['message' => 'Token is valid']);
});
Route::get('/checkdb', [UserController::class, 'checkDatabaseConnection']);
###########
#  IMAGE  #
###########
Route::get('/image/{encryptedPath}', function($encryptedPath) {
    try {
        $decrypted = Crypt::decrypt($encryptedPath);
    }
    catch (DecryptException $e){
        abort(404, 'File not found or invalid encryption.');
    }
    $decrypted = ltrim($decrypted, '/storage/');
    $decrypted = 'app/public/' . $decrypted;
    if (file_exists(storage_path($decrypted))) {
        return response()->file(storage_path($decrypted));
    }
    abort(404, 'File not found.');
});

Route::middleware('auth:sanctum')->group(function () {
    ##########
    #  User  #
    ##########
    Route::get('/user', [UserController::class, 'index']);

    Route::get('/verify-token', function () {
        return response()->json(['message' => 'Token is valid']);
    });

    #########################
    #  Role and Permission  #
    #########################
    Route::apiResource('/roles', RoleController::class);
    Route::post('/assignroleuser', [RoleController::class, 'assignRoleToUser']);
    Route::get('/permissions', [PermissionController::class, 'index']);

    ###########
    #  jadwall  #
    ###########
    Route::post('/schedule/check', [ScheduleGeneratorController::class, 'check']);
    Route::post('/schedule/generate', [ScheduleGeneratorController::class, 'generate']);
    Route::get('/schedule/show', [ScheduleGeneratorController::class, 'show']);
    Route::post('/schedule/publish', [ScheduleGeneratorController::class, 'publish']);
    Route::post('/schedule/swap', [ScheduleGeneratorController::class, 'swap']);

    ######################
    #  STALL and SHIFT  #
    ######################
    Route::get('/stalls', [StallController::class, 'index'])->middleware('can:view-stall');
    Route::get('/stalls/{id}', [StallController::class, 'show'])->middleware('can:view-stall');
    Route::post('/stalls', [StallController::class, 'store'])->middleware('can:add-stall');
    Route::put('/stalls/{id}', [StallController::class, 'update'])->middleware('can:update-stall');
    Route::delete('/stalls/{id}', [StallController::class, 'destroy'])->middleware('can:remove-stall');
    Route::apiResource('/shifts', ShiftController::class);

    ################################
    #  Payroll Admin and Employee  #
    ################################
    Route::prefix('admin/payroll')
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

    #############
    # Employee  #
    #############
    Route::get('/pegawai/{id}', [EmployeesController::class, 'show']);
    Route::put('/pegawai/{id}', [EmployeesController::class, 'update'])->middleware('can:update-employee');
    Route::delete('/pegawai/{id}', [EmployeesController::class, 'destroy'])->middleware('can:remove-employee');
    Route::get('/pegawai', [EmployeesController::class, 'index']);
    Route::post('/add', [EmployeesController::class, 'store_employee'])->middleware('can:add-employee');
    Route::post('/add-user', [EmployeesController::class, 'store_user']);

    Route::post('/logout', [LogoutController::class, 'logout']);


    ##################
    #  Belom Dipake  #
    ##################
    Route::get('/beranda', [Beranda::class, 'index']);

});

####################
#  FALLBACK ROUTE  #
####################
Route::fallback(function () {
    return response()->json([
        'status' => 'Not Found',
        'message' => 'Route tidak ditemukan.'
    ], 404);
});
