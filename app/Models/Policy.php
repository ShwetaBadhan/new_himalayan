<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Policy extends Model
{
      protected $fillable = [
        'travel_details_id',
        'cancellation_policy',
        'payment_policy',
];
    public function travelDetail() {
        return $this->belongsTo(TravelDetail::class);
    }
}
