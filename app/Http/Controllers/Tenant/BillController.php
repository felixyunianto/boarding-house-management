<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\Payment;
use App\Services\PaymentGateway\MidtransService;
use App\Services\Tenant\BillService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Throwable;

class BillController extends Controller
{
    public function index(Request $request, BillService $billService)
    {
        $bills = $billService->paginate(
            userId: Auth::id(),
            status: $request->status,
            search: $request->search
        );

        $stats = $billService->getStats(Auth::id());

        return view('tenant.bills.index', compact(
            'bills',
            'stats'
        ));
    }

    public function show(string $_, int $bill, BillService $billService)
    {
        $bill = $billService->findForUser(
            id: $bill,
            userId: Auth::id()
        );

        return view('tenant.bills.show', compact('bill'));
    }

    public function pay(string $_, int $bill, BillService $billService, MidtransService $midtransService)
    {
        try {
            $bill = $billService->findForUser(
                id: $bill,
                userId: Auth::id()
            );

            if ($bill->status === 'paid') {
                return back()->with('error', 'Tagihan sudah dibayar.');
            }

            if ($bill->status === 'cancelled') {
                return back()->with('error', 'Tagihan sudah dibatalkan.');
            }

            $orderId = 'JK-' . $bill->invoice_number . '-' . now()->timestamp;

            $payment = Payment::create([
                'bill_id' => $bill->id,
                'amount' => $bill->amount,
                'payment_method' => 'midtrans',
                'status' => 'pending',
                'gateway' => 'midtrans',
                'external_id' => $orderId,
            ]);

            $payload = [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => (int) $bill->amount,
                ],
                'customer_details' => [
                    'first_name' => Auth::user()->name ?? 'Tenant',
                    'email' => Auth::user()->email ?? 'tenant@example.com',
                ],
                'item_details' => [
                    [
                        'id' => $bill->invoice_number,
                        'price' => (int) $bill->amount,
                        'quantity' => 1,
                        'name' => $bill->title,
                    ],
                ],
                'callbacks' => [
                    'finish' => route('tenant.payments.finish', [
                        'tenant' => request()->route('tenant'),
                    ]),

                    'error' => route('tenant.payments.error', [
                        'tenant' => request()->route('tenant'),
                    ]),

                    'pending' => route('tenant.payments.pending', [
                        'tenant' => request()->route('tenant'),
                    ]),
                ],
            ];

            $snapToken = $midtransService->createSnapToken($payload);

            $paymentUrl = 'https://app.sandbox.midtrans.com/snap/v2/vtweb/' . $snapToken;

            $payment->update([
                'payment_url' => $paymentUrl,
            ]);

            return redirect($paymentUrl);
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Gagal membuat pembayaran.');
        }
    }

    public function invoice(string $_, int $bill, BillService $billService)
    {
        $bill = $billService->findForUser(
            id: $bill,
            userId: Auth::id()
        );

        $pdf = Pdf::loadView(
            'pdf.invoice',
            compact('bill')
        );

        return $pdf->download(
            'invoice-' . $bill->invoice_number . '.pdf'
        );
    }
}
