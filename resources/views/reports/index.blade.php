<x-app-layout>
    <x-slot name="header">Reports</x-slot>
    <div class="row g-3">
        <div class="col-md-4"><form method="get" class="card card-body">
            <h6>Daily sales</h6>
            <input type="date" name="date" value="{{ today()->toDateString() }}" class="form-control mb-2">
            @foreach (['html' => 'View', 'pdf' => 'PDF', 'csv' => 'CSV'] as $f => $label)
                <button class="btn btn-sm btn-outline-primary mb-1" formaction="{{ route('reports.export', ['daily-sales', $f]) }}">{{ $label }}</button>
            @endforeach
        </form></div>
        @foreach (['pipeline' => 'Production pipeline', 'unpaid' => 'Unpaid invoices'] as $type => $title)
            <div class="col-md-4"><div class="card card-body">
                <h6>{{ $title }}</h6>
                @foreach (['html' => 'View', 'pdf' => 'PDF', 'csv' => 'CSV'] as $f => $label)
                    <a class="btn btn-sm btn-outline-primary mb-1" href="{{ route('reports.export', [$type, $f]) }}">{{ $label }}</a>
                @endforeach
            </div></div>
        @endforeach
    </div>
</x-app-layout>
