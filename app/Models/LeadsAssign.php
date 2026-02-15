<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadsAssign extends Model
{
    protected $fillable = [
        'lead_id',
        'user_id',
    ];
}
