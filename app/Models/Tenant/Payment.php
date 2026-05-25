<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $connection = 'tenant';

    protected $fillable = [
        'bill_id',
        'amount',
        'paid_at',
        'payment_method',
        'status',
        'gateway',
        'external_id',
        'payment_url',
        'notes',
    ];

    protected $casts = [
        'amount' => 'integer',
        'paid_at' => 'datetime',
    ];

    public function bill()
    {
        return $this->belongsTo(Bill::class);
    }
}
