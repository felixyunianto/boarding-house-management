<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    protected $connection = 'mysql';
    
    protected $fillable = [
        'name',
        'address',
        'billing_generate_day',
        'billing_due_day',
        'bank_name',
        'bank_account_name',
        'bank_account_number',
        'status',
        'owner_id',
        'subdomain',
        'database_name'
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
        return 'http://' . $this->subdomain . '.jagacost.test:8080';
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
