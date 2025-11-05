<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Stall extends Model
{
    protected $table = 'stalls';

    protected $fillable = [
        'name',
        'address',
        'location',
        'status'
    ];

    

}
