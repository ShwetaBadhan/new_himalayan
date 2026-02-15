<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TermsCondition extends Model
{
    protected $fillable = [
        'travel_details_id',
        'terms_conditions',
    ];
  public function travelDetail() {
    return $this->belongsTo(TravelDetail::class);

 }
}
