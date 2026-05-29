<?php

namespace App\Services\TenantOwner;

use App\Models\Tenant;
use App\Models\User;
use App\Repositories\TenantOwner\TenantRepository;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TenantService
{
    public function __construct(
        protected TenantRepository $tenantRepository,
    ) {}

    public function paginateByOwner(
        int $ownerId,
        int $perPage = 10,
        ?string $search = null
    ) {
        return $this->tenantRepository
            ->paginateByOwner($ownerId, $perPage);
    }

    public function create(User $owner, array $data): Tenant
    {
        $databaseName = $this->generateDatabaseName();


        // 1. Create tenant
        $tenant = Tenant::create([
            'owner_id' => $owner->id,
            'name' => $data['name'],
            'subdomain' => $this->generateUniqueSubdomain($data['name']),
            'database_name' => $databaseName,
            'status' => 'active',
            'address' => $data['address'],
        ]);

        // 2. Attach owner
        DB::table('tenant_user')->insert([
            'tenant_id' => $tenant->id,
            'user_id' => $owner->id,
            'role' => 'owner',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. Create database
        DB::statement("CREATE DATABASE `$databaseName`");

        // 4. Run migration
        $this->runTenantMigrations($databaseName);

        return $tenant;
    }

    private function generateUniqueSubdomain(string $name): string
    {
        $baseSubdomain = Str::slug($name);

        $subdomain = $baseSubdomain;
        $counter = 1;

        while (Tenant::where('subdomain', $subdomain)->exists()) {
            $subdomain = $baseSubdomain . '-' . $counter;
            $counter++;
        }

        return $subdomain;
    }

    private function generateDatabaseName(): string
    {
        do {
            $databaseName = 'tenant_' . Str::lower(Str::random(10));
        } while (Tenant::where('database_name', $databaseName)->exists());

        return $databaseName;
    }

    private function runTenantMigrations(string $databaseName): void
    {
        Config::set('database.connections.tenant.database', $databaseName);

        DB::purge('tenant');
        DB::reconnect('tenant');

        Artisan::call('migrate', [
            '--database' => 'tenant',
            '--path' => 'database/migrations/tenant',
            '--force' => true,
        ]);
    }
}
