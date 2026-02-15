<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'travel_details_id',
        'flight_price',
        'visa_price',
        'land_package',
        'per_person_price',
        'total_price',
];


public function travelDetail() {
    return $this->belongsTo(TravelDetail::class);
}

}
