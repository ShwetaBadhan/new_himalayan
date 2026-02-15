<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leads extends Model
{
    protected $fillable = [
        'masked_id',
        'client_name',
        'client_type',
        'mobile',
        'email',
        'destination',
        'travel_month',
        'from_date',
        'last_date',
        'adult',
        'child',
        'infant',
        'lead_source',
        'priority',
        'service',
        'remarks',
        'date',
        'time',
        'status'
    ];

public function users()
{
    return $this->belongsToMany(User::class, 'leads_assigns', 'lead_id', 'user_id');

}

public function travelDetails()
{
    return $this->hasMany(TravelDetail::class);
}


public function statusUpdates()
{
    return $this->hasMany(LeadStatusUpdate::class, 'lead_id');
}


public function installmentsconfirm()
{
    return $this->hasMany(InstallmentDetails::class);
}

public function accountDetails()
{
    return $this->hasMany(AccountDetails::class, 'lead_id');
}


}
