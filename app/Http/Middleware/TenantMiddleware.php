<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use App\Repositories\TenantRepository;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class TenantMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $host = $request->getHost();

        $parts = explode('.', $host);

        $subdomain = $parts[0];

        if ($subdomain === 'example') {
            return $next($request);
        }

        $tenant = Tenant::where(
            'subdomain',
            $subdomain
        )->first();

        if (!$tenant) {
            abort(404);
        }

        if ($tenant->status !== 'active') {
            abort(403);
        }

        Config::set(
            'database.connections.tenant.database',
            $tenant->database_name
        );

        DB::purge('tenant');

        DB::reconnect('tenant');

        app()->instance('tenant', $tenant);

        session([
            'tenant_id' => $tenant->id,
            'tenant_subdomain' => $tenant->subdomain
        ]);

        return $next($request);
    }
}
