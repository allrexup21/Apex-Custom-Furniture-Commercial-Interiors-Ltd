<x-app-layout>
    <x-slot name="header">{{ $order->exists ? 'Edit schedule — '.$order->order_number : 'New order' }}</x-slot>
    <form method="post" id="orderForm" action="{{ $order->exists ? route('orders.update', $order) : route('orders.store') }}" class="card card-body" style="max-width:700px">
        @csrf @if ($order->exists) @method('PUT') @endif
        @if ($order->exists)
            <p>{{ $order->client->name }} — {{ $order->product->name }} × {{ $order->quantity }}</p>
        @else
            <x-sel name="client_id" label="Client" :options="$clients->pluck('name', 'id')" blank="— choose client —" />
            <x-sel name="product_id" label="Product" :options="$products->mapWithKeys(fn ($p) => [$p->id => $p->name.' ('.number_format($p->price, 2).')'])" blank="— choose product —" />
            <x-f name="quantity" type="number" min="1" value="1" />
        @endif
        <x-sel name="craftsman_id" label="Craftsman" :options="$crafts->pluck('name', 'id')" :value="$order->craftsman_id" blank="— choose craftsman —" />
        <x-sel name="designer_id" label="Designer" :options="$designers->pluck('name', 'id')" :value="$order->designer_id" blank="— none —" />
        <x-f name="start_date" type="date" :value="$order->start_date?->toDateString()" />
        <x-f name="due_date" type="date" :value="$order->due_date?->toDateString()" />
        <div class="mb-2"><label class="form-label">Client specifications</label><textarea name="specifications" rows="4" class="form-control">{{ old('specifications', $order->specifications) }}</textarea></div>
        <div id="avail" class="alert alert-secondary py-2">Choose product, quantity, craftsman and dates to check material stock and workshop capacity.</div>
        <button class="btn btn-primary">Save</button>
    </form>
    @push('scripts')
    <script>
        const form = document.getElementById('orderForm'), box = document.getElementById('avail');
        if (form.elements.product_id) {
            let timer;
            const check = () => {
                clearTimeout(timer);
                timer = setTimeout(async () => {
                    const q = new URLSearchParams();
                    ['product_id', 'quantity', 'craftsman_id', 'start_date', 'due_date'].forEach(n => form.elements[n].value && q.set(n, form.elements[n].value));
                    if (!q.has('product_id') || !q.has('quantity')) return;
                    const res = await fetch('{{ route('ajax.availability') }}?' + q, { headers: { Accept: 'application/json' } });
                    if (!res.ok) return;
                    const d = await res.json();
                    box.className = 'alert py-2 ' + (d.ok ? 'alert-success' : 'alert-danger');
                    box.style.whiteSpace = 'pre-line';
                    box.textContent = d.ok ? 'Materials and workshop capacity OK.' : d.problems.join('\n');
                }, 300);
            };
            form.addEventListener('input', check);
            form.addEventListener('change', check);
        }
    </script>
    @endpush
</x-app-layout>
