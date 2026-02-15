<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FlightDetail extends Model
{
    protected $fillable = [
        'travel_details_id',
        'flight_screenshot',
        'date',
        'flight_name',
        'departure_location',
        'departure_time',
        'arrival_location',
        'arrival_time',
        'class',
        'ticket_price',
        'stops',

  ];
      public function travelDetail() {
          return $this->belongsTo(TravelDetail::class);
      }
}
