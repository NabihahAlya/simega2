<?php

namespace App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller\ShiftController;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Http\Request;
use App\Models\Stall;
use App\Models\Shift;
use Illuminate\Database\Eloquent\ModelNotFoundException;

use Illuminate\Support\Facades\DB;


class StallController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stalls = Stall::get();

        return response()->json([
            'message' => 'Success',
            'data' => $stalls
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'address' => 'required|min:8',
            'location' => 'required|string',
            'status' => 'required|in:Open,Closed',
            'image' => 'required|image|mimes:jpeg,png,jpg,svg|max:2048'
        ]);

        if ($validator->fails()){
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi data gagal',
                'erors' => $validator->errors()
            ], 400);
        }

        list($latitude, $longitude) = explode(',', $request->location);

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $file = $request->file('image');
            if (!$file->isValid()){
                return response()->json([
                    'status' => 'error',
                    'message' => 'File image tidak valid'
                ], 400);
            }
            $filename = time() . '_' . $file->getClientOriginalName();
            $request->image->move(public_path('storage/uploads'), $filename);
            $fileUrl = Storage::url('uploads/' . $filename);
            $encryptedFile = Crypt::encrypt($fileUrl);
        }

        $stall = new Stall();
        $stall->name = $request->name;
        $stall->address = $request->address;
        $stall->status = $request->status;
        $stall->location = DB::raw("POINT(" . $longitude . ", " . $latitude . ")");
        $stall->image = $encryptedFile;
        $stall->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Data kedai berhasil dibuat!',
            'stall' => $stall
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $stall = Stall::find($id);
            return response()->json([
                'message' => 'Success',
                'data' => $stall,
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Stall not found',
                'data' => null,
            ], 404);
        }
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $project = Stall::find($id);
        $project->name = $request->name;
        $project->address = $request->address;
        $project->save();
        return response()->json($project);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Stall::destroy($id);
        return response()->json(['message' => 'Deleted']);
    }

    public function addShiftToStall($stallId, $shiftId, $number_of_workers)
    {
        $shift = Shift::find($stallId);

        if ($shift) {
            $shift->stalls()->attach($stallId, ['numbers_of_workers' => $number_of_workers]);
            return response()->json(['message' => 'Shift added to stall successfully!']);
        }

        return response()->json(['message' => 'Shift not found'], 404);
    }
}
