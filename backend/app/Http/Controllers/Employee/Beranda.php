<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Beranda extends Controller
{
    public function index(){
        return response()->json([
            'message' => "Berhasil memuat data",
            'stalls' => [[
                    'name' => 'Sebastien',
                    'address' => '',
                    ''
                ],
                [
                    ''
                ],
            ],
        ], 200);
    }
}
