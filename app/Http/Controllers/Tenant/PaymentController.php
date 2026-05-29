<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\Payment;
use App\Services\Tenant\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class PaymentController extends Controller
{
    public function index(Request $request, PaymentService $paymentService)
    {
        $payments = $paymentService->paginate(
            userId: Auth::id(),
            status: $request->status,
            search: $request->search
        );

        $stats = $paymentService->getStats(Auth::id());

        return view('tenant.payments.index', compact(
            'payments',
            'stats'
        ));
    }

    public function show(string $_, int $payment, PaymentService $paymentService)
    {
        $payment = $paymentService->findForUser(
            id: $payment,
            userId: Auth::id()
        );

        return view('tenant.payments.show', compact(
            'payment'
        ));
    }

    public function receipt(string $_, int $payment, PaymentService $paymentService)
    {
        $payment = $paymentService->findForUser(
            id: $payment,
            userId: Auth::id()
        );

        if ($payment->status !== 'paid') {
            return back()->with('error', 'Receipt hanya tersedia untuk pembayaran berhasil.');
        }

        $pdf = Pdf::loadView('pdf.receipt', compact('payment'));

        return $pdf->download(
            'receipt-' . $payment->external_id . '.pdf'
        );
    }

    public function finish(Request $request)
    {
        $orderId = $request->order_id;

        $payment = Payment::query()
            ->where('external_id', $orderId)
            ->latest()
            ->first();

        if (! $payment) {
            return redirect()
                ->route('tenant.payments.index', [
                    'tenant' => request()->route('tenant'),
                ]);
        }

        return match ($payment->status) {
            'paid' => view(
                'tenant.payments.finish',
                compact('payment')
            ),

            'pending' => view(
                'tenant.payments.pending',
                compact('payment')
            ),

            'expired',
            'failed',
            'cancelled' => view(
                'tenant.payments.error',
                compact('payment')
            ),

            default => view(
                'tenant.payments.pending',
                compact('payment')
            ),
        };
    }

    public function pending()
    {
        return view('tenant.payments.pending');
    }

    public function error()
    {
        return view('tenant.payments.error');
    }
}
