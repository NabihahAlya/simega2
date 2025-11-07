<?php

namespace App\Models;
use Illuminate\Support\Facades\DB;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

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
        }
        return $stalls;
    }

    public static function find($id)
    {
        // Query manual untuk mendapatkan data stall dengan lokasi berbentuk POINT
        $stall = DB::table('stalls')
                    ->selectRaw('id, name, address, ST_AsText(location) as location, image, created_at, updated_at')
                    ->where('id', $id)
                    ->first();

        if ($stall) {
            // Mengubah format lokasi menjadi bentuk yang lebih bisa dimengerti
            $stall->location = self::mapLocation($stall->location);

            // Mendapatkan relasi shifts yang terhubung dengan stall menggunakan relasi many-to-many
            $stall->shifts = Shift::whereIn('id', function($query) use ($id) {
                $query->select('shift_id')
                    ->from('stall_shift')
                    ->where('stall_id', $id);
            })->get();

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
