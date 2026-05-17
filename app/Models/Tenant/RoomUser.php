<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;

class RoomUser extends Model
{
    protected $connection = 'tenant';

    protected $table = 'room_user';

    protected $fillable = [
        'room_id',
        'user_id',
        'check_in',
        'check_out',
        'status',
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
