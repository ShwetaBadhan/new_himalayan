<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AllPolicy extends Model
{

    protected $fillable = [

        'cancellation_policy',
        'payment_policy',
    ];
}
