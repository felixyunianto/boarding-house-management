<?php

namespace App\Console\Commands;

use App\Mail\BillReminderMail;
use Illuminate\Console\Command;

use App\Models\Tenant as MainTenant;
use App\Models\Tenant\Bill;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class SendBillReminderEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bills:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send bill reminder emails';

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

                    /**
                     * H-3 reminder
                     */
                    $upcomingBills = Bill::query()
                        ->where('status', 'unpaid')
                        ->whereDate('due_date', now()->addDays(3))
                        ->get();

                    foreach ($upcomingBills as $bill) {

                        $user = User::find($bill->user_id);

                        if (! $user?->email) {
                            continue;
                        }

                        Mail::to($user->email)->send(new BillReminderMail(user: $user,bill: $bill,type: 'upcoming'));

                        $this->info(
                            "[UPCOMING] {$user->email}"
                        );
                    }

                    /**
                     * Overdue reminder
                     */
                    $overdueBills = Bill::query()
                        ->where('status', 'overdue')
                        ->get();

                    foreach ($overdueBills as $bill) {

                        $user = User::find($bill->user_id);

                        if (! $user?->email) {
                            continue;
                        }

                        Mail::to($user->email)
                            ->send(
                                new BillReminderMail(
                                    user: $user,
                                    bill: $bill,
                                    type: 'overdue'
                                )
                            );

                        $this->info(
                            "[OVERDUE] {$user->email}"
                        );
                    }
                }
            });

        $this->info('Bill reminders sent.');
    }
}
