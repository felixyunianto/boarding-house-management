<?php

namespace App\Services\Tenant;

use Illuminate\Support\Facades\DB;

class TenantResolver
{
    public function findUserByEmail($email)
    {
        $index = DB::table('tenant_users_index')
            ->where('email', $email)
            ->first();

        if (!$index) return null;

        return (object) [
            'id' => $index->user_identifier,
            'email' => $email,
            'tenant_id' => $index->tenant_id
        ];
    }
}
