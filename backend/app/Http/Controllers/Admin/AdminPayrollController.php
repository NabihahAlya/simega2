<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payroll;

class AdminPayrollController extends Controller
{
    // Tambah data gaji (POST)
    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id' => 'required|integer',
            'period_id' => 'required|integer',
            'salary' => 'required|numeric',
            'salary_deduction' => 'nullable|numeric',
            'total_salary' => 'required|numeric',
        ]);

        $payroll = Payroll::create($data);

        return response()->json([
            'status' => true,
            'message' => 'Data gaji berhasil ditambahkan',
            'data' => $payroll
        ]);
    }

    // List semua payroll pegawai berdasarkan tahun + bulan
    public function indexByYearMonth($year, $month)
    {
        $payroll = Payroll::whereYear('created_at', $year)
                           ->whereMonth('created_at', $month)
                           ->get();

        return response()->json([
            'status' => true,
            'year' => $year,
            'month' => $month,
            'data' => $payroll
        ]);
    }

    // Detail payroll satu pegawai
    public function detail($employee_id, $year, $month)
    {
        $payroll = Payroll::where('employee_id', $employee_id)
                          ->whereYear('created_at', $year)
                          ->whereMonth('created_at', $month)
                          ->first();

        if (!$payroll) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $payroll
        ]);
    }
}
