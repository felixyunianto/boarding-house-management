<h2>
    Halo {{ $user->name }},
</h2>

@if ($type === 'overdue')

<p>
    Tagihan Anda telah melewati tanggal jatuh tempo.
</p>

@else

<p>
    Tagihan Anda akan jatuh tempo dalam 3 hari.
</p>

@endif

<ul>
    <li>Invoice: {{ $bill->invoice_number }}</li>
    <li>Total: Rp {{ number_format($bill->amount, 0, ',', '.') }}</li>
    <li>Jatuh Tempo: {{ $bill->due_date?->format('d M Y') }}</li>
</ul>

<p>
    Silakan lakukan pembayaran melalui portal JagaCost.
</p>