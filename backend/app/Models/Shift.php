<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    protected $table = 'shifts';

    protected $fillable = [
        'start_time',
        'finish_time',
        'number_of_wrokers'
    ];


    /**
     * Relation table shift M-to-M
     */

    public function shifts()
    {
        return $this->belongsToMany(Shift::class, 'stall_shift')->withPivot('numbers_of_workers');
    }

}
