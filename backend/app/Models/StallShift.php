<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // Tambahkan ini (walaupun opsional)
use Illuminate\Database\Eloquent\Model;
// Hapus use App\Models\User; jika sudah ada di file ini
// Hapus use App\Models\Stall; jika sudah ada di file ini

class StallShift extends Model // 🛑 PERBAIKAN CLASS NAME DI SINI
{
    // Cek: Jika nama tabel di database kamu adalah 'stall_shift', 
    // maka protected $table harus dipertahankan.
    protected $table = 'stall_shift'; 
    
    // Tambahkan kembali kolom relasi yang hilang:
    protected $fillable = [
        'stall_id', 
        'shift_id', 
        'number_of_workers'
    ]; 
    
    // ...
}