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
                'message' => 'Berhasil mengambil data kedai',
                'data' => $stalls
            ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'address' => 'required|min:8',
            'location' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,svg|max:2048',
            'shifts'               => 'sometimes|array',
            'shifts.*.start_time'  => 'required_with:shifts|date_format:H:i:s',
            'shifts.*.finish_time' => 'required_with:shifts|date_format:H:i:s',
            'shifts.*.number_of_workers' => 'required_with:shifts|integer|min:1'
        ]);

        list($latitude, $longitude) = explode(',', $request->location);

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('uploads', $filename, 'public');
            if (!$file->isValid()){
                return response()->json([
                    'status' => 'error',
                    'message' => 'File image tidak valid'
                ], 500);
            }
            $fileUrl = Storage::url('uploads/' . $filename);
            $encryptedFile = Crypt::encrypt($fileUrl);
        }

        $stall = new Stall();
        $stall->name = $request->name;
        $stall->address = $request->address;
        $stall->location = DB::raw("POINT(" . $longitude . ", " . $latitude . ")");
        $stall->image = $encryptedFile;
        $stall->save();


        if($request->shifts){
            foreach($request->shifts as $s){
                $start_time = $s['start_time'];
                $finish_time = $s['finish_time'];
                $number_of_workers = $s['number_of_workers'];
                $shift = Shift::where('start_time', $start_time,)->where('finish_time', $finish_time)->first();
                if ($shift) {
                    $shift->stalls()->attach($stall->id, ['number_of_workers' => $number_of_workers]);
                } else {
                    $shift = new Shift();
                    $shift->start_time = $start_time;
                    $shift->finish_time = $finish_time;
                    $shift->save();
                    $shift->stalls()->attach($stall_id, ['number_of_workers' => $number_of_workers]);
                }
            }
        }

        return response()->json([
            'message' => 'Data kedai berhasil dibuat!',
            'data' => [
                "id" => $stall->id,
                "name" => $stall->name,
                "address" => $stall->address,
                "location" => ["longitude" => $longitude, "latitude" => $latitude],
                "image" =>  $stall->image,
                "shifts" => $stall->shifts,
                "created_at" => $stall->created_at,
                "updated_at" => $stall->updated_at
            ]
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $stall = Stall::find($id);

        if($stall == null){
            return response()->json([
                'message' => 'Kedai tidak ditemukan',
                'data' => [],
            ], 404);
        }
        return response()->json([
            'message' => 'Berhasil mendapatkan data kedai',
            'data' => $stall,
        ], 200);

    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string',
            'address' => 'required|min:8',
            'location' => 'required|string',
            'image' => 'image|mimes:jpeg,png,jpg,svg|max:2048',
            'shifts'               => 'sometimes|array',
            'shifts.*.start_time'  => 'required_with:shifts|date_format:H:i:s',
            'shifts.*.finish_time' => 'required_with:shifts|date_format:H:i:s',
            'shifts.*.number_of_workers' => 'required_with:shifts|integer|min:1'
        ]);

        $stall = Stall::find($id);
        if($stall == null){
            return response()->json([
                'message' => 'Kedai tidak ditemukan',
                'data' => [],
            ], 404);
        }

        $stall->name = ($stall->name != $request->name) ? $request->name : $stall->name;
        $stall->address = ($stall->address != $request->address) ? $request->address : $stall->address;

        list($latitude_req, $longitude_req) = explode(',', $request->location);

        if ($stall->location['latitude'] != $latitude_req || $stall->location['longitude'] != $longitude_req) {
            $latitude = $latitude_req;
            $longitude = $longitude_req;
        } else {
            $latitude = $stall->location['latitude'];
            $longitude = $stall->location['longitude'];
        }
        $stall->location = DB::raw("POINT(" . $longitude . ", " . $latitude . ")");

        if ($request->hasFile('image') ){
            $image_path = Crypt::decrypt($stall->image);
            if (str_starts_with($image_path, '/storage/')) {
                $image_path = substr($image_path, strlen('/storage/'));
            }

            if ($stall->image && Storage::disk('public')->exists($image_path)) {
                Storage::disk('public')->delete($image_path);
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('uploads', $filename, 'public');
            if (!$file->isValid()){
                return response()->json([
                    'status' => 'error',
                    'message' => 'File image tidak valid'
                ], 500);
            }
            $fileUrl = Storage::url('uploads/' . $filename);
            $encryptedFile = Crypt::encrypt($fileUrl);
            $stall->image = $encryptedFile;

        }

        $stall->save();
        $shifts = [];
        if($request->shifts){
            foreach($request->shifts as $s){
                $start_time_req = $s['start_time'];
                $finish_time_req = $s['finish_time'];
                $number_of_workers_req = $s['number_of_workers'];
                $shift = Shift::where('start_time', $start_time_req,)->where('finish_time', $finish_time_req)->first();
                if ($shift) {
                    $existingShift = DB::table('stall_shift')
                    ->where('stall_id', $stall->id)
                    ->where('shift_id', $shift->id)
                    ->first();
                    $shifts[] = $shift;
                    if ($existingShift == null){
                        $shift->stalls()->attach($stall->id, ['number_of_workers' => $number_of_workers_req]);
                    }
                } else{
                    $shift = new Shift();
                    $shift->start_time = $start_time_req;
                    $shift->finish_time = $finish_time_req;
                    $shift->save();
                    $shifts[] = $shift;
                    $shift->stalls()->attach($stall->id, ['number_of_workers' => $number_of_workers_req]);
                }
            }
        }

        return response()->json([
            'message' => 'Data kedai berhasil diubah!',
            'data' => [
                "id" => $stall->id,
                "name" => $stall->name,
                "address" => $stall->address,
                "location" => ["longitude" => $longitude, "latitude" => $latitude],
                "image" =>  $stall->image,
                "shifts" => $shift,
                "created_at" => $stall->created_at,
                "updated_at" => $stall->updated_at
            ]
        ], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $stall = Stall::find($id);
        if (!$stall){
            return response()->json([
                'message' => 'Kedai tidak ditemukan'
            ], 404);
        }

        $image_path = Crypt::decrypt($stall->image);

        if (str_starts_with($image_path, '/storage/')) {
            $image_path = substr($image_path, strlen('/storage/'));
        }

        if ($stall->image && Storage::disk('public')->exists($image_path)) {
            Storage::disk('public')->delete($image_path);
        }

        Stall::destroy($id);
        return response()->json(['message' => 'Data kedai berhasil dihapus']);
    }
}
