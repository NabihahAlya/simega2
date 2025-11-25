<?php

namespace App\Models;
use App\Models\User; 
use Illuminate\Support\Facades\Storage; 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employees extends Model 
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'date_of_birth',
        'phone_number',
        'status',
        'image', 
    ];

    protected $appends = ['image_url'];
    
    public function getImageUrlAttribute(){
        $karcis = $this->image; 
        if ($karcis && Storage::disk('public')->exists($karcis)) {
            return asset('storage/' . $karcis);
        }
        return asset('storage/pegawai/default.svg');
    }
    
    public function user(){
        return $this->belongsTo(User::class, 'user_id'); 
    }
}