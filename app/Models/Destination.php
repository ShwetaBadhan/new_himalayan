<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{

    protected $fillable = [
        'country_id',
        'city_id',
    ];
}
