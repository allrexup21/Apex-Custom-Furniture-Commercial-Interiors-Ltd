<x-app-layout>
    <x-slot name="header">Orders</x-slot>
    <form class="row g-2 mb-3">
        <div class="col-auto"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Order number or client"></div>
        <div class="col-auto"><select name="status" class="form-select"><option value="">All stages</option>@foreach (\App\Models\Order::STAGES as $s)<option @selected(request('status') === $s)>{{ $s }}</option>@endforeach</select></div>
        <div class="col-auto"><button class="btn btn-outline-secondary">Filter</button>
            @if (in_array(auth()->user()->role, ['admin', 'sales']))<a class="btn btn-primary" href="{{ route('orders.create') }}">New order</a>@endif</div>
    </form>
    <table class="table table-sm bg-white">
        <tr><th>Order</th><th>Client</th><th>Product</th><th>Qty</th><th>Craftsman</th><th>Stage</th><th>Due</th><th class="text-end">Total</th></tr>
        @forelse ($orders as $o)
            <tr><td><a href="{{ route('orders.show', $o) }}">{{ $o->order_number }}</a></td><td>{{ $o->client->name }}</td><td>{{ $o->product->name }}</td><td>{{ $o->quantity }}</td>
                <td>{{ $o->craftsman?->name }}</td><td><span class="badge text-bg-secondary">{{ $o->status }}</span></td><td>{{ $o->due_date->toDateString() }}</td><td class="text-end">{{ number_format($o->total, 2) }}</td></tr>
        @empty
            <tr><td colspan="8">No orders found.</td></tr>
        @endforelse
    </table>
    {{ $orders->links('pagination::bootstrap-5') }}
</x-app-layout>
