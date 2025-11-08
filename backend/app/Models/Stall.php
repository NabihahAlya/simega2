<?php

namespace App\Models;
use Illuminate\Support\Facades\DB;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Shift;
use App\Models\Stall_shift;

class Stall extends Model
{
    protected $table = 'stalls';

    protected $fillable = [
        'name',
        'address',
        'status',
        'location',
        'image'
    ];

    /**
     * Relation table shift M-to-M
     */
    public function shifts()
    {
        return $this->belongsToMany(Shift::class, 'stall_shift')->withPivot('number_of_workers');
    }

    public static function get()
    {
        $stalls = DB::table('stalls')
            ->selectRaw('id, name, address, ST_AsText(location) as location, image, created_at, updated_at')->get();

        foreach ($stalls as $stall){
            $stall->location = self::mapLocation($stall->location);
            $stall->shifts = DB::table('shifts')
            ->join('stall_shift', 'shifts.id', '=', 'stall_shift.shift_id')
            ->where('stall_shift.stall_id', $stall->id)
            ->select('shifts.id', 'shifts.start_time', 'shifts.finish_time', 'stall_shift.number_of_workers', 'shifts.created_at', 'shifts.updated_at')
            ->get();
        }
        return $stalls;
    }

    public static function find($id)
    {
        $stall = DB::table('stalls')
                    ->selectRaw('id, name, address, ST_AsText(location) as location, image, created_at, updated_at')
                    ->where('id', $id)
                    ->first();

        if ($stall) {
            $stall->location = self::mapLocation($stall->location);

            $stall->shifts = DB::table('shifts')
            ->join('stall_shift', 'shifts.id', '=', 'stall_shift.shift_id')
            ->where('stall_shift.stall_id', $stall->id)
            ->select('shifts.id', 'shifts.start_time', 'shifts.finish_time', 'stall_shift.number_of_workers', 'shifts.created_at', 'shifts.updated_at')
            ->get();

            return $stall;
        }

        return null; // Jika stall tidak ditemukan
    }

    private static function mapLocation($value){
        $coordinates = explode(' ', trim(str_replace(['POINT(', ')'], '', $value)));
        $longitude = $coordinates[0];
        $latitude = $coordinates[1];
        return ['longitutde' => $longitude, 'latitude' => $latitude];
    }


}
