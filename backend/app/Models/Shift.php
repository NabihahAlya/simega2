<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Stall;

class Shift extends Model
{
    protected $table = 'shifts';

    protected $fillable = [
        'start_time',
        'finish_time'
    ];


    /**
     * Relation table shift M-to-M
     */

    public function stalls()
    {
        return $this->belongsToMany(Stall::class, 'stall_shift', 'shift_id', 'stall_id',)->withPivot('number_of_workers');
    }

}
