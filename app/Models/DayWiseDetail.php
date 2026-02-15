<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DayWiseDetail extends Model
{
    protected $fillable = [
        'travel_details_id',
        'total_days',
        'title',
        'description',
    ];
 public function travelDetail() {
        return $this->belongsTo(TravelDetail::class);
}
}
