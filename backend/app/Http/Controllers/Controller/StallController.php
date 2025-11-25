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
use Illuminate\Support\Facades\Log;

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
            'address' => 'required|string',
            'location' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,svg|max:2048',
            'shifts' => 'sometimes|array',
            'shifts.*.start_time' => 'required_with:shifts|date_format:H:i:s',
            'shifts.*.finish_time' => 'required_with:shifts|date_format:H:i:s',
            'shifts.*.number_of_workers' => 'required_with:shifts|integer|min:1'
        ]);

        list($latitude, $longitude) = explode(',', $request->location);

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('uploads', $filename, 'public');
            if (!$file->isValid()) {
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

        if ($request->has('shifts')) {
            $shifts = $request->input('shifts');
            foreach ($shifts as $shift_req) {
                $start_time = $shift_req['start_time'];
                $finish_time = $shift_req['finish_time'];
                $number_of_workers = $shift_req['number_of_workers'];

                $shift = Shift::where('start_time', $start_time)->where('finish_time', $finish_time)->first();
                if ($shift) {
                    $shift->stalls()->attach($stall->id, ['number_of_workers' => $number_of_workers]);
                } else {
                    $shift = new Shift();
                    $shift->start_time = $start_time;
                    $shift->finish_time = $finish_time;
                    $shift->save();
                    $shift->stalls()->attach($stall->id, ['number_of_workers' => $number_of_workers]);
                }
            }
        }

        return response()->json([
            'message' => 'Data kedai berhasil dibuat!',
            'data' => [
                "id" => $stall->id,
                "name" => $stall->name,
                "address" => $stall->address, 'UTF-8', 'auto',
                "location" => ["longitude" => $longitude, "latitude" => $latitude],
                "image" => $stall->image,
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
            'address' => 'required|string',
            'location' => 'required|string',
            'image' => 'image|mimes:jpeg,png,jpg,svg|max:2048',
            'shifts'               => 'sometimes|array',
            'shifts.*.start_time'  => 'required_with:shifts|date_format:H:i:s',
            'shifts.*.finish_time' => 'required_with:shifts|date_format:H:i:s',
            'shifts.*.number_of_workers' => 'required_with:shifts|integer|min:1'
        ]);

        $data = Stall::find($id);
        $stall = $data['stall'];
        $stall_shifts = $data['shifts'];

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

        foreach ($request->shifts as $s){
            $shifts_request[] = [
                $s['start_time'],
                $s['finish_time']
            ];
        }

        foreach ($stall_shifts as $s){
            $sifts_stall[] = [
                $s->start_time,
                $s->finish_time
            ];
        }

        $data_shifts = $this->diff_time_slots($shifts_request, $sifts_stall);
        $add_shifts = $data_shifts['add_shifts'];
        $remove_shifts = $data_shifts['remove_shifts'];
        $same_shifts = $data_shifts['same_shifts'];
        $index_same1 = $data_shifts['index_same1'];
        $index_same2 = $data_shifts['index_same2'];
        $index_add = $data_shifts['index_add'];

        $shifts = [];

        if($same_shifts){
            foreach($same_shifts as $index => $s){
                if($request->shifts[$index_same1[$index]]['number_of_workers'] != $stall_shifts[$index_same1[$index]]->number_of_workers){
                    $shift = Shift::where('start_time', $s[0])->where('finish_time', $s[1])->first();
                    $shifts[] = $shift;
                    $shift->stalls()->updateExistingPivot($stall->id ,['number_of_workers' => $request->shifts[$index_same1[$index]]['number_of_workers']]);
                }
            }
        }

        if($remove_shifts){
            foreach($remove_shifts as $index => $s){
                $shift = Shift::where('start_time', $s[0])->where('finish_time', $s[1])->first();
                $shift->stalls()->detach($stall->id);
            }
        }

        if($add_shifts){
            foreach($add_shifts as $index => $s){
                $shift = Shift::where('start_time', $s[0])->where('finish_time', $s[1])->first();
                if ($shift){
                    $shifts[] = $shift;
                    $shift->stalls()->attach($stall->id ,['number_of_workers' => $request->shifts[$index_add[$index]]['number_of_workers']]);
                } else {
                    $shift = new Shift();
                    $shift->start_time = $s[0];
                    $shift->finish_time = $s[1];
                    $shift->save();
                    $shifts[] = $shift;
                    $shift->stalls()->attach($stall->id, ['number_of_workers' => $request->shifts[$index_add[$index]]['number_of_workers']]);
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
                "shifts" => $shifts,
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

    public function diff_time_slots($req, $stall) {
        $add_shifts = [];
        $remove_shifts = [];
        $same_shifts = [];
        $index_same1 = [];
        $index_same2 = [];
        $index_add = [];

        foreach ($req as $index => $slot) {
            if (!in_array($slot, $stall)) {
                $add_shifts[] = $slot;
                $index_add[] = $index;
            } else {
                $same_shifts[] = $slot;
                $index_same1[] = $index;
            }
        }
        foreach ($stall as $index => $slot) {
            if (!in_array($slot, $req)) {
                $remove_shifts[] = $slot;
            } else {
                $index_same2[] = $index;
            }
        }

        return ['add_shifts' => $add_shifts, 'remove_shifts' => $remove_shifts, 'same_shifts' => $same_shifts, 'index_same1' => $index_same1, 'index_same2' => $index_same2, 'index_add' => $index_add];
    }
}
