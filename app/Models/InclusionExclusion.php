<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InclusionExclusion extends Model
{
    protected $fillable = [
        'travel_details_id',
        'inclusion',
        'exclusion',
];
    public function travelDetail() {
        return $this->belongsTo(TravelDetail::class);
    }

}
