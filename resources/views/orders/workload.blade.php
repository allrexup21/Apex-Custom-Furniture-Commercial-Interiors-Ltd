<x-app-layout>
    <x-slot name="header">Craftsman workload</x-slot>
    <div class="row g-3">
        @foreach ($crafts as $c)
            <div class="col-md-6"><div class="card card-body">
                <h6>{{ $c->name }} <span class="badge text-bg-{{ $c->craftOrders->count() >= $c->capacity ? 'danger' : 'success' }}">{{ $c->craftOrders->count() }} / {{ $c->capacity }}</span></h6>
                @forelse ($c->craftOrders as $o)
                    <div class="small"><a href="{{ route('orders.show', $o) }}">{{ $o->order_number }}</a> — {{ $o->client->name }} — {{ $o->status }} — {{ $o->start_date->toDateString() }} → {{ $o->due_date->toDateString() }}</div>
                @empty
                    <div class="small text-muted">No active orders.</div>
                @endforelse
            </div></div>
        @endforeach
    </div>
</x-app-layout>
