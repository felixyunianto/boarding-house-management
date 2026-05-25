<?php

namespace App\Console\Commands;

use App\Mail\BillGeneratedMail;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

use App\Models\Tenant as MainTenant;
use App\Models\Tenant\Bill;
use App\Models\Tenant\RoomUser;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class GenerateMonthlyBills extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bills:generate-monthly';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate monthly bills for all active residents';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        MainTenant::query()
            ->where('status', 'active')
            ->chunk(50, function ($tenants) {
                foreach ($tenants as $tenant) {
                    $now = now();

                    $generateDay = min(
                        $tenant->billing_generate_day,
                        $now->daysInMonth
                    );

                    if (! app()->environment('local') && $now->day !== $generateDay) {
                        continue;
                    }

                    config([
                        'database.connections.tenant.database' => $tenant->database_name,
                    ]);

                    DB::purge('tenant');
                    DB::reconnect('tenant');

                    $this->generateForTenant($tenant, $now);
                }
            });

        $this->info('Monthly bills generated.');
    }

    private function generateForTenant($tenant, $now): void
    {
        $periodStart = $now->copy()->startOfMonth();
        $periodEnd = $now->copy()->endOfMonth();

        $dueDay = min(
            $tenant->billing_due_day,
            $periodEnd->daysInMonth
        );

        $dueDate = $periodEnd->copy()->day($dueDay);

        RoomUser::query()
            ->with('room')
            ->where('status', 'active')
            ->chunk(100, function ($residents) use ($periodStart, $periodEnd, $dueDate) {
                foreach ($residents as $resident) {
                    $bill = Bill::query()->firstOrCreate(
                        [
                            'user_id' => $resident->user_id,
                            'room_id' => $resident->room_id,
                            'period_start' => $periodStart->toDateString(),
                            'period_end' => $periodEnd->toDateString(),
                        ],
                        [
                            'invoice_number' => $this->generateInvoiceNumber(),
                            'title' => 'Tagihan Sewa ' . $periodStart->translatedFormat('F Y'),
                            'description' => 'Tagihan sewa kamar untuk periode ' .
                                $periodStart->format('d M Y') .
                                ' - ' .
                                $periodEnd->format('d M Y'),
                            'amount' => $resident->room->price,
                            'due_date' => $dueDate->toDateString(),
                            'status' => 'unpaid',
                        ]
                    );

                    if ($bill->wasRecentlyCreated) {
                        $user = User::find($resident->user_id);

                        if ($user && $user->email) {

                            if (app()->environment('local')) {
                                Log::info('Bill generated email', [
                                    'email' => $user->email,
                                    'invoice' => $bill->invoice_number,
                                ]);

                                continue;
                            }

                            Mail::to($user->email)->send(
                                new BillGeneratedMail($user, $bill)
                            );
                        }
                    }
                }
            });
    }


    private function generateInvoiceNumber(): string
    {
        return 'INV-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));
    }
}
