<?php

namespace App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Shift;

class ShiftController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $shifts = Shift::get();
        return response()->json(['shifts' => $shifts]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'start_time' => 'required|date_format:H:i:s',
            'finish_time' => 'required|date_format:H:i:s'
        ]);

        if ($validator->fails()){
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi data gagal',
                'erors' => $validator->errors()
            ], 400);
        }

        try{
            $shift = new Shift();
            $shift->start_time = $request->start_time;
            $shift->finish_time = $request->finish_time;
            $shift->save();
            return response()->json([
                'status' => "Success",
                'message' => 'Berhasil membuat shift',
                'return' => 1
            ],200);

        } catch(\Exception $e){
            if ($e->getCode() == 23000) {
                return response()->json([
                    'status' => 'Failed',
                    'message' => 'Start time dan finish time sudah tersedia.',
                    'return' => 0
                ], 400);
            }
            return response()->json([
                'status' => 'Error',
                'message' => "Terjadi keasalahan saat menambahkan shift"
            ],400);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $shift = Shift::find($id);
        return response()->json(['Shift' => $shift]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'start_time' => 'required|date_format:H:i:s',
            'finish_time' => 'required|date_format:H:i:s'
        ]);

        if ($validator->fails()){
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi data gagal',
                'erors' => $validator->errors()
            ], 400);
        }

        $shift = Shift::find($id);
        $shift->start_time = $request->start_time;
        $shift->finish_time = $request->finish_time;
        $shift->save();
        return response()->json(['status' => "success"]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Shift::destroy($id);
        return response()->json(['status' => "success"]);
    }
}
