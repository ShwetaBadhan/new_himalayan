<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstallmentDetails extends Model
{
     protected $fillable = [
        'account_detail_id',
        'lead_id',
        'itinerary_id',
        'no_of_installments',
        'installment',
        'status',
        'amount',
        'payment_date',
        'notes',
        'base_price',
        'tcs',
        'sub_total',
        'total_price',
           
    ];

    public function account()
    {
        return $this->belongsTo(AccountDetails::class, 'account_detail_id');
    }

    public function confirmlead()
{
    return $this->belongsTo(Leads::class, 'lead_id');


    
}
}
