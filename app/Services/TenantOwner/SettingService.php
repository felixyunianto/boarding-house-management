<?php

namespace App\Services\TenantOwner;

use App\Repositories\TenantOwner\SettingRepository;

class SettingService
{
    public function __construct(
        protected SettingRepository $settingRepository
    ) {}

    public function getCurrentTenant(string $subdomain)
    {
        return $this->settingRepository->findBySubdomain(
            $subdomain
        );
    }

    public function update(string $subdomain, array $data): void
    {
        $tenant = $this->settingRepository->findBySubdomain($subdomain);

        $this->settingRepository->update(
            $tenant->id,
            $data
        );
    }
}
