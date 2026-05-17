<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $connection = 'tenant';

    protected $fillable = [
        'name',
        'price',
        'status',
        'description',
    ];

    public function roomUsers()
    {
        return $this->hasMany(RoomUser::class);
    }

    public function activeResident()
    {
        return $this->hasOne(RoomUser::class)
            ->where('status', 'active');
    }
}
