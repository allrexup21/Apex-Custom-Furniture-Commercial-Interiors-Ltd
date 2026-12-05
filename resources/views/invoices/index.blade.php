<x-app-layout>
    <x-slot name="header">Invoices</x-slot>
    <form class="row g-2 mb-3">
        <div class="col-auto"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Invoice, order or client"></div>
        <div class="col-auto"><select name="status" class="form-select"><option value="">All</option><option value="unpaid" @selected(request('status') === 'unpaid')>Unpaid / partial</option></select></div>
        <div class="col-auto"><button class="btn btn-outline-secondary">Filter</button></div>
    </form>
    <table class="table table-sm bg-white">
        <tr><th>Invoice</th><th>Order</th><th>Client</th><th class="text-end">Amount</th><th class="text-end">Balance</th><th>Due</th><th>Status</th></tr>
        @forelse ($invoices as $i)
            <tr><td><a href="{{ route('invoices.show', $i) }}">{{ $i->number }}</a></td><td>{{ $i->order->order_number }}</td><td>{{ $i->order->client->name }}</td>
                <td class="text-end">{{ number_format($i->amount, 2) }}</td><td class="text-end">{{ number_format($i->balance, 2) }}</td><td>{{ $i->due_date->toDateString() }}</td><td>{{ $i->status }}</td></tr>
        @empty
            <tr><td colspan="7">No invoices found.</td></tr>
        @endforelse
    </table>
    {{ $invoices->links('pagination::bootstrap-5') }}
</x-app-layout>
