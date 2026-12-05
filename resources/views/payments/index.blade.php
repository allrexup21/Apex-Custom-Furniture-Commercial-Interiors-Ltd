<x-app-layout>
    <x-slot name="header">Payments</x-slot>
    <form class="row g-2 mb-3">
        <div class="col-auto"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Reference, invoice or client"></div>
        <div class="col-auto"><input type="date" name="from" value="{{ request('from') }}" class="form-control"></div>
        <div class="col-auto"><input type="date" name="to" value="{{ request('to') }}" class="form-control"></div>
        <div class="col-auto"><button class="btn btn-outline-secondary">Filter</button></div>
    </form>
    <table class="table table-sm bg-white">
        <tr><th>Date</th><th>Invoice</th><th>Client</th><th>Method</th><th>Reference</th><th class="text-end">Amount</th><th></th></tr>
        @forelse ($payments as $p)
            <tr><td>{{ $p->paid_at->toDateString() }}</td><td><a href="{{ route('invoices.show', $p->invoice) }}">{{ $p->invoice->number }}</a></td><td>{{ $p->invoice->order->client->name }}</td>
                <td>{{ $p->method }}</td><td>{{ $p->reference }}</td><td class="text-end">{{ number_format($p->amount, 2) }}</td><td><a href="{{ route('payments.receipt', $p) }}">Receipt</a></td></tr>
        @empty
            <tr><td colspan="7">No payments found.</td></tr>
        @endforelse
    </table>
    {{ $payments->links('pagination::bootstrap-5') }}
</x-app-layout>
