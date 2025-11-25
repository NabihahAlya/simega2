<?php

namespace App\Models;
use App\Models\User; 
use Illuminate\Support\Facades\Storage; 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Stall;

class Employees extends Model 
{
    use HasFactory;
    protected $table = 'employees';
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

    

    // public function stalls()
    // {
        
    //     return $this->belongsToMany(
    //         Stall::class, 
    //         'employee_stall', // Asumsi nama tabel pivot kamu untuk Employees - Stall
    //         'employee_id',    // Kunci di pivot merujuk ke Model Employees
    //         'stall_id'        // Kunci di pivot merujuk ke Model Stall
    //     );
    // }

    public function stalls()
    {
        return $this->belongsToMany(Stall::class, 'employee_stall', 'employee_id', 'stall_id');
    }

    public function schedules()
{
    return $this->belongsToMany(
        Schedule::class, 
        'employee_schedule', 
        'employee_id', 
        'schedule_id' 
    );
}
}