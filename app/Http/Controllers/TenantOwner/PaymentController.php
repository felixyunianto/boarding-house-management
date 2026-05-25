<?php

namespace App\Http\Controllers\TenantOwner;

use App\Http\Controllers\Controller;
use App\Services\TenantOwner\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request, PaymentService $paymentService)
    {
        $payments = $paymentService->paginate(
            search: $request->search,
            status: $request->status
        );

        $stats = $paymentService->getStats();

        return view('tenant_owner.payments.index', compact(
            'payments',
            'stats'
        ));
    }

    public function show(string $_, int $payment, PaymentService $paymentService)
    {
        $payment = $paymentService->find($payment);

        return view('tenant_owner.payments.show', compact(
            'payment'
        ));
    }
}
