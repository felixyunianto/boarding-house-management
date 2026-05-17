<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    protected $fillable = [
        'owner_id',
        'name',
        'subdomain',
        'database_name',
        'status',
        'address'
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'tenant_user'
        )->withPivot('role')->withTimestamps();
    }

    public function getUrlAttribute(): string
    {
        return 'http://' . $this->subdomain . '.example.test:8080';
    }

    public function getOwnerDashboardUrlAttribute(): string
    {
        return config('app.protocol')
            . '://'
            . $this->subdomain
            . '.'
            . config('app.domain')
            . '/owner/dashboard';
    }
}
