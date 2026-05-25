<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    protected $connection = 'tenant';

    protected $fillable = [
        'room_id',
        'user_id',
        'invoice_number',
        'title',
        'description',
        'period_start',
        'period_end',
        'amount',
        'due_date',
        'status',
        'paid_at',
    ];

    protected $casts = [
        'period_start' => 'date',
        'period_end' => 'date',
        'due_date' => 'date',
        'paid_at' => 'datetime',
        'amount' => 'integer',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function getComputedStatusAttribute(): string
    {
        if (
            $this->status === 'unpaid' &&
            $this->due_date &&
            $this->due_date->isPast()
        ) {
            return 'overdue';
        }

        return $this->status;
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
