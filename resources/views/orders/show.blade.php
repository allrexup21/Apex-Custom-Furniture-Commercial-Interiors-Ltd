<x-app-layout>
    @php $role = auth()->user()->role; @endphp
    <x-slot name="header">{{ $order->order_number }} <span class="badge text-bg-secondary fs-6">{{ $order->status }}</span></x-slot>
    <div class="row g-3">
        <div class="col-md-6">
            <div class="card card-body">
                <p class="mb-1"><b>Client:</b> {{ $order->client->name }} {{ $order->client->company ? '('.$order->client->company.')' : '' }}</p>
                <p class="mb-1"><b>Product:</b> {{ $order->product->name }} × {{ $order->quantity }}</p>
                <p class="mb-1"><b>Total:</b> {{ number_format($order->total, 2) }}</p>
                <p class="mb-1"><b>Craftsman:</b> {{ $order->craftsman?->name ?? '—' }} &nbsp; <b>Designer:</b> {{ $order->designer?->name ?? '—' }}</p>
                <p class="mb-1"><b>Schedule:</b> {{ $order->start_date->toDateString() }} → {{ $order->due_date->toDateString() }}</p>
                <p class="mb-0"><b>Specifications:</b><br>{!! nl2br(e($order->specifications ?: '—')) !!}</p>
                @if (in_array($role, ['admin', 'sales']))<a class="btn btn-sm btn-outline-primary mt-2 align-self-start" href="{{ route('orders.edit', $order) }}">Edit schedule / specs</a>@endif
            </div>

            @if (in_array($role, ['admin', 'sales', 'designer', 'craftsman']))
                <form method="post" action="{{ route('orders.status', $order) }}" class="card card-body mt-3">@csrf @method('PATCH')
                    <label class="form-label">Production stage</label>
                    <div class="input-group"><select name="status" class="form-select">@foreach (\App\Models\Order::STAGES as $s)<option @selected($order->status === $s)>{{ $s }}</option>@endforeach</select><button class="btn btn-primary">Update</button></div>
                </form>
            @endif

            @if ($order->invoice)
                <div class="card card-body mt-3">Invoice <a href="{{ route('invoices.show', $order->invoice) }}">{{ $order->invoice->number }}</a> — {{ $order->invoice->status }}</div>
            @elseif (in_array($role, ['admin', 'accountant']))
                <form method="post" action="{{ route('invoices.store', $order) }}" class="card card-body mt-3">@csrf
                    <x-f name="due_date" label="Invoice due date" type="date" />
                    <button class="btn btn-success">Generate invoice</button>
                </form>
            @endif
        </div>

        <div class="col-md-6">
            <h6>Design blueprints &amp; revision history</h6>
            @forelse ($order->revisions as $rev)
                <div class="card card-body mb-2 py-2">
                    <div class="small text-muted">{{ $rev->created_at->format('Y-m-d H:i') }} — {{ $rev->user->name }}</div>
                    {!! nl2br(e($rev->note)) !!}
                    @if ($rev->file_path)<a href="{{ route('revisions.download', $rev) }}">Download file</a>@endif
                </div>
            @empty
                <p class="text-muted">No design revisions yet.</p>
            @endforelse
            @if (in_array($role, ['admin', 'sales', 'designer']))
                <form method="post" action="{{ route('orders.revise', $order) }}" enctype="multipart/form-data" class="card card-body mt-3">@csrf
                    <div class="mb-2"><label class="form-label">Revision note</label><textarea name="note" rows="3" class="form-control" required></textarea></div>
                    <div class="mb-2"><input type="file" name="file" class="form-control"></div>
                    <button class="btn btn-outline-primary">Add revision</button>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>
