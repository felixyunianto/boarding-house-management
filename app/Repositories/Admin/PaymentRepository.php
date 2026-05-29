<?php

namespace App\Repositories\Admin;

use App\Models\Tenant as MainTenant;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PaymentRepository
{
    public function paginate(): Collection
    {
        $payments = collect();

        MainTenant::query()
            ->where('status', 'active')
            ->get()
            ->each(function ($tenant) use (&$payments) {

                config([
                    'database.connections.tenant.database'
                    => $tenant->database_name,
                ]);

                DB::purge('tenant');
                DB::reconnect('tenant');

                $items = DB::connection('tenant')
                    ->table('payments')
                    ->latest()
                    ->limit(20)
                    ->get()
                    ->map(function ($payment) use ($tenant) {

                        $payment->tenant_name = $tenant->name;
                        $payment->tenant_subdomain = $tenant->subdomain;

                        return $payment;
                    });

                $payments = $payments->concat($items);
            });

        return $payments
            ->sortByDesc('created_at')
            ->values();
    }

    public function find(int $id)
    {
        return $this->paginate()
            ->firstWhere('id', $id);
    }

    public function getStats(): array
    {
        $payments = $this->paginate();

        return [
            'total_revenue' => $payments
                ->where('status', 'paid')
                ->sum('amount'),

            'total_transactions' => $payments->count(),

            'pending_payments' => $payments
                ->where('status', 'pending')
                ->count(),

            'failed_payments' => $payments
                ->whereIn('status', ['failed', 'expired'])
                ->count(),
        ];
    }

    public function getTopTenants()
    {
        return $this->paginate()
            ->where('status', 'paid')
            ->groupBy('tenant_name')
            ->map(function ($items, $tenantName) {
                return (object) [
                    'tenant_name' => $tenantName,
                    'tenant_subdomain' => $items->first()->tenant_subdomain,
                    'total' => $items->sum('amount'),
                    'transactions' => $items->count(),
                ];
            })
            ->sortByDesc('total')
            ->take(5)
            ->values();
    }
}
