<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelDetail extends Model
{
    protected $fillable = [

        'tarvel_details_id',
        'city_name',
        'hotel_name',
        'days',
        'nights',
        'star_rating',
        'food',
        'accommodation_type',

    ];

    public function travelDetail() {
        return $this->belongsTo(TravelDetail::class);
    }
}
