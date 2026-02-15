<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountDetails extends Model
{
   
    protected $fillable = [

    'lead_id',
    'itinerary_id',
    'client_name',
    'mobile',
    'email',
    'invoice_no',
    'destination',
    'price',
    'start_date',
    'total_days',
    
];

     public function installments()
    {
        return $this->hasMany(InstallmentDetails::class, 'account_detail_id');
    }

    // App\Models\AccountDetails.php
      public function lead()
    {
    return $this->belongsTo(Leads::class, 'lead_id');
     }


     public function travelDetail()
{
    return $this->belongsTo(TravelDetail::class, 'itinerary_id');

    
}


     }