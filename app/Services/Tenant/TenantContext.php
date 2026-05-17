<?php

namespace App\Services\Tenant;

use Illuminate\Support\Facades\DB;

class TenantContext
{
    public function boot($tenantId)
    {
        $tenant = DB::table('tenants')
            ->where('id', $tenantId)
            ->first();

        if (!$tenant) {
            abort(404, 'Tenant DB not found');
        }

        // switch DB dynamically
        config([
            'database.connections.tenant.database' => $tenant->database_name,
        ]);

        DB::purge('tenant');
        DB::reconnect('tenant');

        app()->instance('tenant_id', $tenant->id);
    }

    public function id()
    {
        return app('tenant_id') ?? session('tenant_id');
    }
}
