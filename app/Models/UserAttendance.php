<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAttendance extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'email',
        'date',
        'login_time',
        'logout_time',
        'status',
        'remarks',
        'on_leave',
        'latitude',
        'longitude',
        'country',
        'state',
        'city',
        'address',
        'ip_address',
    ];


    //  public function user()
    // {
    //     return $this->belongsTo(User::class);
    // }


     public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

}
