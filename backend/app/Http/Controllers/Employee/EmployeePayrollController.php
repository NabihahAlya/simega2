<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Payroll;
use Illuminate\Http\Request;

class EmployeePayrollController extends Controller
{
    /**
     * List payroll (Januari–Desember) milik pegawai
     * contoh: GET /employee/payroll/2025
     */
    public function listByYear($year)
    {
        $employee_id = auth()->user()->employee_id;

        $payroll = Payroll::where('employee_id', $employee_id)
            ->whereYear('created_at', $year)
            ->orderBy('created_at')
            ->get();

        if ($payroll->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'Tidak ada data payroll pada tahun tersebut'
            ], 404);
        }

        // Ringkas bulan
        $monthList = $payroll->map(function ($item) {
            return [
                'month' => $item->created_at->format('m'),
                'salary' => $item->salary,
                'total_salary' => $item->total_salary,
            ];
        });

        return response()->json([
            'status' => true,
            'employee_id' => $employee_id,
            'year' => $year,
            'data' => $monthList
        ]);
    }

    /**
     * Detail payroll salah satu bulan
     * contoh: GET /employee/payroll/detail/2025/11
     */
    public function detail($year, $month)
    {
        $employee_id = auth()->user()->employee_id;

        $payroll = Payroll::where('employee_id', $employee_id)
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->first();

        if (!$payroll) {
            return response()->json([
                'status' => false,
                'message' => 'Data payroll bulan tersebut tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'payroll' => $payroll
        ]);
    }
}
