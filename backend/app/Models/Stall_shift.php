<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stall_shift extends Model
{
    protected $table = 'stall_shift';
    protected $fillable = ['number_of_workers'];
}
