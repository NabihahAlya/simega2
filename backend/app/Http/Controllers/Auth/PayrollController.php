<?php

//namespace App\Http\Controllers\Auth;

// use App\Http\Controllers\Controller;
// use App\Models\Payroll;
// use Illuminate\Http\Request;

// class PayrollController extends Controller
// {
//     /**
//      * Get all payroll data
//      */
//     public function index()
//     {
//         return response()->json(Payroll::all());
//     }

//     /**
//      * Get payroll by ID
//      */
//     public function show($id)
//     {
//         $payroll = Payroll::find($id);

//         if (!$payroll) {
//             return response()->json(['message' => 'Data ID tersebut tidak ditemukan'], 404);
//         }

//         return response()->json([
//             'status' => true,
//             'data' => $payroll
//         ]);
//     }

//     /**
//      * Step 1:
//      * Get available months by year
//      */
//     public function getByYear($year)
//     {
//         $payroll = Payroll::whereYear('created_at', $year)->get();


//         if ($payroll->isEmpty()) {
//             return response()->json(['message' => 'Data tahun tidak ditemukan'], 404);
//         }

//         return response()->json([
//             'status' => true,
//             'year' => $year,
//             'data' => $payroll
//         ]);
//     }

    
//     public function getByYearMonth($year, $month)
// {
//     $payroll = Payroll::whereYear('created_at', $year)
//                       ->whereMonth('created_at', $month)
//                       ->get();

//         if ($payroll->isEmpty()) {
//             return response()->json(['message' => 'Data bulan tidak ditemukan'], 404);
//         }

//         return response()->json([
//             'status' => true,
//             'year' => $year,
//             'month' => $month,
//             'data' => $payroll
//         ]);
//     }

    
//     public function store(Request $request)
//     {
//         $data = $request->validate([
//             'employee_id' => 'required|integer',
//             'period_id' => 'required|integer',
//             'salary' => 'required|numeric',
//             'salary_deduction' => 'nullable|numeric',
//             'total_salary' => 'required|numeric',
//         ]);

//         $payroll = Payroll::create($data);

//         return response()->json([
//             'message' => 'Data berhasil disimpan',
//             'data' => $payroll
//         ]);
//     }
// }
