<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TravelDetail extends Model
{
    protected $fillable = [
        'title',
        'destination',
        'date',
        'number_of_travellers',
        'total_days',
        'per_person_price',
        'number_of_adults',
        'number_of_childs',
        'lead_id',
        'slug'
        ];

     public function hotelDetails()
{
    return $this->hasMany(HotelDetail::class);
}

public function flightDetails()
{
    return $this->hasMany(FlightDetail::class);
}

public function inclusionExclusion()
{
    return $this->hasMany(InclusionExclusion::class);
}

public function dayWiseDetails()
{
    return $this->hasMany(DayWiseDetail::class);
}

public function termsCondition()
{
    return $this->hasOne(TermsCondition::class);
}

public function policy()
{
    return $this->hasOne(Policy::class);
}

public function payment()
{
    return $this->hasMany(Payment::class);
}

public function lead()
{
    return $this->belongsTo(Leads::class);
}


public function accountDetails()
{
    return $this->hasOne(AccountDetails::class, 'itinerary_id');
}

}
