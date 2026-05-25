<?php

namespace App\Services\TenantOwner;

use App\Models\Tenant\Bill;
use App\Repositories\TenantOwner\BillRepository;
use Illuminate\Support\Str;

class BillService
{
    public function __construct(
        protected BillRepository $billRepository
    ) {}

    public function paginate(?string $search = null, ?string $status = null)
    {
        return $this->billRepository->paginate(
            search: $search,
            status: $status
        );
    }

    public function getStats(): array
    {
        return $this->billRepository->getStats();
    }

    public function getActiveResidents()
    {
        return $this->billRepository->getActiveResidents();
    }

    public function store(array $data): void
    {
        $resident = $this->billRepository->findRoomUser(
            $data['room_user_id']
        );

        $periodStart = \Carbon\Carbon::parse(
            $data['period_start']
        );

        $periodEnd = \Carbon\Carbon::parse(
            $data['period_end']
        );

        $this->billRepository->create([
            'room_id' => $resident->room_id,
            'user_id' => $resident->user_id,
            'invoice_number' => $this->generateInvoiceNumber(),
            'title' => sprintf(
                'Tagihan Sewa %s',
                $periodStart->translatedFormat('F Y')
            ),
            'description' => $data['description'],
            'period_start' => $periodStart,
            'period_end' => $periodEnd,
            'amount' => $data['amount'],
            'due_date' => $data['due_date'],
            'status' => 'unpaid',
        ]);
    }

    public function find(int $id): Bill
    {
        return $this->billRepository->find($id);
    }

    private function generateInvoiceNumber(): string
    {
        return 'INV-' . now()->format('Ymd') . '-' . Str::upper(
            Str::random(6)
        );
    }

    public function markPaid(int $id): void
    {
        $bill = $this->billRepository->find($id);

        if ($bill->status === 'paid') {
            return;
        }

        if ($bill->status === 'cancelled') {
            throw new \Exception('Tagihan yang dibatalkan tidak bisa ditandai lunas.');
        }

        $this->billRepository->createPayment([
            'bill_id' => $bill->id,
            'amount' => $bill->amount,
            'paid_at' => now(),
            'payment_method' => 'manual',
            'status' => 'paid',
            'gateway' => null,
            'external_id' => null,
            'payment_url' => null,
            'notes' => 'Pembayaran ditandai lunas secara manual oleh owner.',
        ]);

        $this->billRepository->update($bill->id, [
            'status' => 'paid',
            'paid_at' => now(),
        ]);
    }

    public function cancel(int $id): void
    {
        $bill = $this->billRepository->find($id);

        if ($bill->status === 'paid') {
            throw new \Exception('Tagihan yang sudah lunas tidak dapat dibatalkan');
        }

        if ($bill->status === 'cancelled') return;

        $this->billRepository->update($id, [
            'status' => 'cancelled'
        ]);
    }

    public function update(int $id, array $data): void
    {
        $bill = $this->billRepository->find($id);

        if ($bill->status === 'paid') {
            throw new \Exception('Tagihan yang sudah lunas tidak dapat diedit.');
        }

        $this->billRepository->update($bill->id, [
            'title' => $data['title'],
            'period_start' => $data['period_start'],
            'period_end' => $data['period_end'],
            'amount' => $data['amount'],
            'due_date' => $data['due_date'],
            'description' => $data['description'] ?? null,
        ]);
    }
}
