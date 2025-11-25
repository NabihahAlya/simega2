<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    use HasFactory;

    // Laravel default: nama tabel plural → payroll
    protected $table = 'payroll';

    // Kolom yang bisa diisi
    protected $fillable = [
        'employee_id',
        'period_id',
        'salary',
        'salary_deduction',
        'total_salary',
    ];

    // Laravel pakai created_at & updated_at
    public $timestamps = true;

    /**
     * RELATIONSHIP
     */

    // Payroll dimiliki oleh 1 pegawai
    public function employee()
    {
        return $this->belongsTo(Employeed::class, 'employee_id');
    }

    // Payroll terhubung ke 1 periode gaji
    public function period()
    {
        return $this->belongsTo(Period::class, 'period_id');
    }
}
