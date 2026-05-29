<?php

namespace App\Exports;

use App\Models\Tenant\Expense;
use App\Models\Tenant\Payment;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;


class FinancialReportExport implements FromArray, WithHeadings
{
    public function headings(): array
    {
        return [
            'Type',
            'Title',
            'Description',
            'Amount',
            'Date',
        ];
    }

    public function array(): array
    {
        $payments = Payment::query()
            ->where('status', 'paid')
            ->latest('paid_at')
            ->get()
            ->map(fn($payment) => [
                'Income',
                'Pembayaran',
                $payment->payment_method ?? '-',
                $payment->amount,
                optional($payment->paid_at)
                    ->format('Y-m-d H:i:s'),
            ]);

        $expenses = Expense::query()
            ->latest('expense_date')
            ->get()
            ->map(fn($expense) => [
                'Expense',
                $expense->title,
                $expense->category,
                $expense->amount,
                optional($expense->expense_date)
                    ->format('Y-m-d'),
            ]);

        return $payments
            ->concat($expenses)
            ->sortByDesc(fn($item) => $item[4])
            ->values()
            ->toArray();
    }
}
