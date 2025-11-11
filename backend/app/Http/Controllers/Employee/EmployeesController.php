<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Employees;
use Illuminate\Http\Request;


class EmployeesController extends Controller
{

    public function index()
    {
        $employees = Employees::with('user')->get(); 
        return response()->json(['data' => $employees]);
    }

public function show($id)
    {
        $employee = Employees::with('user')->where('user_id', $id)->firstOrFail();

        return response()->json(['data' => $employee]);
    }
}