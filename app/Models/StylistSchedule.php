<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StylistSchedule extends Model
{
    protected $table = 'stylist_schedules';

    protected $fillable = [
        'stylist_id',
        'day',
        'start_time',
        'end_time'
    ];

    public function stylist()
    {
        return $this->belongsTo(Stylist::class);
    }
}
