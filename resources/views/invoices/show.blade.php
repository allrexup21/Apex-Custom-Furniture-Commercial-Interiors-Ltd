<x-app-layout>
    <x-slot name="header">Invoice {{ $invoice->number }} <span class="badge text-bg-secondary fs-6">{{ $invoice->status }}</span></x-slot>
    <div class="card card-body mb-3">
        <p class="mb-1">Order <a href="{{ route('orders.show', $invoice->order) }}">{{ $invoice->order->order_number }}</a> — {{ $invoice->order->client->name }}</p>
        <p class="mb-1">Amount {{ number_format($invoice->amount, 2) }} · Paid {{ number_format($invoice->paid, 2) }} · <b>Balance {{ number_format($invoice->balance, 2) }}</b> · Due {{ $invoice->due_date->toDateString() }}</p>
        <a class="btn btn-sm btn-outline-primary align-self-start" href="{{ route('invoices.pdf', $invoice) }}">Download invoice PDF</a>
    </div>
    <h6>Payments</h6>
    <table class="table table-sm bg-white">
        <tr><th>Date</th><th>Method</th><th>Reference</th><th class="text-end">Amount</th><th></th></tr>
        @forelse ($invoice->payments as $p)
            <tr><td>{{ $p->paid_at->toDateString() }}</td><td>{{ $p->method }}</td><td>{{ $p->reference }}</td><td class="text-end">{{ number_format($p->amount, 2) }}</td><td><a href="{{ route('payments.receipt', $p) }}">Receipt</a></td></tr>
        @empty
            <tr><td colspan="5">No payments yet.</td></tr>
        @endforelse
    </table>
    @if ($invoice->balance > 0)
        <form method="post" action="{{ route('pesapal.pay', $invoice) }}" class="card card-body mb-3" style="max-width:500px">@csrf
            <h6><i class="bi bi-credit-card me-1"></i>Pay online with Pesapal <span class="text-muted fw-normal small">· card or mobile money · {{ config('pesapal.currency') }}</span></h6>
            <x-f name="amount" type="number" step="0.01" min="1" :value="$invoice->balance" />
            <button class="btn btn-gold">Pay with Pesapal</button>
        </form>
        @foreach ($invoice->onlinePayments->whereNull('payment_id')->where('status', '!=', 'failed') as $op)
            <div class="small mb-2"><i class="bi bi-hourglass-split"></i> Online payment {{ $op->merchant_reference }} ({{ number_format($op->amount, 2) }}) — {{ $op->status }} · <a href="{{ route('pesapal.check', $op) }}">Check status</a></div>
        @endforeach
    @endif
    @if (in_array(auth()->user()->role, ['admin', 'accountant']) && $invoice->balance > 0)
        <form method="post" action="{{ route('payments.store', $invoice) }}" class="card card-body" style="max-width:500px">@csrf
            <x-f name="amount" type="number" step="0.01" :value="$invoice->balance" />
            <x-sel name="method" :options="['cash' => 'Cash', 'bank' => 'Bank transfer', 'mobile_money' => 'Mobile money', 'card' => 'Card']" />
            <x-f name="reference" />
            <x-f name="paid_at" label="Date paid" type="date" :value="today()->toDateString()" />
            <button class="btn btn-success">Record payment</button>
        </form>
    @endif
</x-app-layout>
