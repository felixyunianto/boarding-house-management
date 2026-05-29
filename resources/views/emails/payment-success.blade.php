<h2>Halo {{ $user->name }},</h2>

<p>Pembayaran Anda berhasil diterima.</p>

<ul>
    <li>Invoice: {{ $payment->bill->invoice_number ?? '-' }}</li>
    <li>Total: Rp {{ number_format($payment->amount, 0, ',', '.') }}</li>
    <li>Metode: {{ strtoupper($payment->payment_method ?? '-') }}</li>
    <li>Dibayar pada: {{ $payment->paid_at?->format('d M Y H:i') }}</li>
</ul>

<p>Terima kasih telah melakukan pembayaran melalui JagaCost.</p>