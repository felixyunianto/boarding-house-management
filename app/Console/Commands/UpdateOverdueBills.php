<?php

namespace App\Console\Commands;

use App\Models\Tenant as MainTenant;
use App\Models\Tenant\Bill;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateOverdueBills extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bills:update-overdue';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update overdue bills';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        MainTenant::query()
            ->where('status', 'active')
            ->chunk(50, function ($tenants) {
                foreach ($tenants as $tenant) {
                    config([
                        'database.connections.tenant.database' => $tenant->database_name,
                    ]);
                    DB::purge('tenant');
                    DB::reconnect('tenant');

                    $updated = Bill::query()
                        ->where('status', 'unpaid')
                        ->whereDate('due_date', '<', now())
                        ->update([
                            'status' => 'overdue',
                        ]);

                    $this->info(
                        "[{$tenant->name}] {$updated} overdue bills updated."
                    );
                }
            });

        $this->info('Overdue bills updated.');
    }
}
