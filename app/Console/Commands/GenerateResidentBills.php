<?php

namespace App\Console\Commands;

use App\Mail\BillGeneratedMail;
use App\Models\Tenant as MainTenant;
use App\Models\Tenant\Bill;
use App\Models\Tenant\RoomUser;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class GenerateResidentBills extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bills:generate-resident';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate recurring bills based on resident check-in date';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        MainTenant::query()->where('status', 'active')->chunk(50, function ($tenants) {
            foreach ($tenants as $tenant) {
                config(['database.connections.tenant.database' => $tenant->database_name]);

                DB::purge('tenant');
                DB::reconnect('tenant');

                $this->generateForTenant($tenant);
            };
        });

        $this->info('Resident bills generated.');

        return self::SUCCESS;
    }

    private function generateForTenant($tenant): void
    {
        $today = now()->startOfDay();

        RoomUser::query()->with('room')->where('status', 'active')->whereNotNull('check_in')
            ->chunk(100, function ($residents) use ($today, $tenant) {
                foreach ($residents as $resident) {
                    $checkIn = Carbon::parse($resident->check_in)->startOfDay();

                    $hasExistingBill = Bill::query()->where('user_id', $resident->user_id)->where('room_id', $resident->room_id)->exists();

                    if (! $hasExistingBill) {
                        continue;
                    }

                    if (!$this->isBillingDay($checkIn, $today)) {
                        continue;
                    }

                    $periodStart = $this->getCurrentPeriodStart($checkIn, $today);
                    $periodEnd = $periodStart->copy()->addMonthNoOverflow()->subDay();

                    $bill = Bill::query()->firstOrCreate(
                        [
                            'user_id' => $resident->user_id,
                            'room_id' => $resident->room_id,
                            'period_start' => $periodStart->toDateString(),
                            'period_end' => $periodEnd->toDateString(),
                        ],
                        [
                            'invoice_number' => $this->generateInvoiceNumber(),
                            'title' => 'Tagihan Sewa ' . $periodStart->translatedFormat('d F Y'),
                            'description' => 'Tagihan sewa kamar periode ' .
                                $periodStart->format('d M Y') .
                                ' - ' .
                                $periodEnd->format('d M Y'),
                            'amount' => $resident->room->price,
                            'due_date' => $periodStart->toDateString(),
                            'status' => 'unpaid',
                        ]
                    );

                    if ($bill->wasRecentlyCreated) {
                        $this->info("[{$tenant->name}] Bill created: {$bill->invoice_number}");

                        $user = User::find($resident->user_id);

                        if ($user?->email) {
                            Mail::to($user->email)->send(
                                new BillGeneratedMail($user, $bill)
                            );
                        }
                    }
                }
            });
    }

    private function isBillingDay(Carbon $checkIn, Carbon $today): bool
    {
        $candidate = $this->getCurrentPeriodStart($checkIn, $today);

        return $candidate->isSameDay($today);
    }

    private function getCurrentPeriodStart(Carbon $checkIn, Carbon $today): Carbon
    {
        $months = $checkIn->diffInMonths($today);

        $candidate = $this->getBillingDate(
            $checkIn,
            $checkIn->copy()->addMonths($months)
        );

        if ($candidate->gt($today)) {

            $candidate = $this->getBillingDate(
                $checkIn,
                $checkIn->copy()->addMonths($months - 1)
            );
        }

        return $candidate;
    }

    private function generateInvoiceNumber(): string
    {
        return 'INV-' . now()->format('YmdHis') . '-' . strtoupper(str()->random(5));
    }

    private function getBillingDate(Carbon $checkIn, Carbon $targetMonth): Carbon
    {
        $billingDay = $checkIn->day;
        $daysInMonth = $targetMonth->daysInMonth;

        return $targetMonth
            ->copy()
            ->day(min($billingDay, $daysInMonth));
    }
}
