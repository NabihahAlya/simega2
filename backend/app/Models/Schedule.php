<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Employee;

class Schedule extends Model
{
    use HasFactory;
    
    // Memastikan model menggunakan tabel 'schedules' (otomatis, tapi bagus jika didefinisikan)
    protected $table = 'schedules'; 
    
    // Mendefinisikan kolom yang boleh diisi (mass assignment)
    protected $fillable = [
        'stall_id',
        'shift_id',
        'date',
        'is_published' // Kolom untuk draft/terbit
    ];

    // Pastikan relasi ke stall ada, meskipun belum dipakai di check()
    public function stall()
    {
        return $this->belongsTo(Stall::class);
    }

    public function employees()
    {
        // 🛑 PERBAIKAN 1: Ganti User::class menjadi Employees::class
        return $this->belongsToMany(
            Employees::class, // HARUS Employees::class
            'employee_schedule', 
            'schedule_id',
            'employee_id' 
        );
    }

    public function shift() // <-- Tambahkan relasi shift jika belum ada
    {
        return $this->belongsTo(Shift::class); // Ganti Shift::class dengan nama Model Shift Anda
    }
}

// public function employees()
//     {
//         // 1. Target: User::class (Karyawan)
//         // 2. Pivot Table: 'employee_schedule'
//         // 3. Foreign Keys: 'schedule_id' dan 'employee_id' (sesuai tabel kamu)
        
//         return $this->belongsToMany(
//             User::class, 
//             'employee_schedule', 
//             'schedule_id',       
//             'employee_id'       // 🛑 Kunci: Merujuk ke kolom 'employee_id' di pivot table
//         );
//         // Hapus semua withPivot() jika kamu tidak ingin ada kolom lain selain schedule_id, employee_id, created_at, updated_at.
//     }
// }