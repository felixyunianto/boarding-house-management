<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(PaymentService $paymentService)
    {
        $stats = $paymentService->getStats();
        $payments = $paymentService->paginate();
        $topTenants = $paymentService->getTopTenants();

        return view('admin.payments.index', compact(
            'stats',
            'payments',
            'topTenants'
        ));
    }

    public function show(int $payment, PaymentService $paymentService)
    {
        $payment = $paymentService->find($payment);

        return view('admin.payments.show', compact(
            'payment'
        ));
    }
}
