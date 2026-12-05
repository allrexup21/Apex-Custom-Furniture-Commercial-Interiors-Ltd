<x-app-layout>
    <x-slot name="header">Materials &amp; stock</x-slot>
    <form method="post" action="{{ route('materials.store') }}" class="row g-2 mb-3">@csrf
        <div class="col"><input name="name" class="form-control" placeholder="Name" required></div>
        <div class="col"><input name="unit" class="form-control" placeholder="Unit (m, kg, pcs)" value="pcs" required></div>
        <div class="col"><input name="stock" type="number" step="0.01" class="form-control" placeholder="Stock" value="0" required></div>
        <div class="col"><input name="reorder_level" type="number" step="0.01" class="form-control" placeholder="Reorder level" value="0" required></div>
        <div class="col-auto"><button class="btn btn-primary">Add</button></div>
    </form>
    <form class="row g-2 mb-3"><div class="col-auto"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search"></div><div class="col-auto"><button class="btn btn-outline-secondary">Search</button></div></form>
    <table class="table table-sm bg-white">
        <tr><th>Name</th><th>Unit</th><th>Stock</th><th>Reorder level</th><th></th></tr>
        @foreach ($materials as $m)
            <tr @class(['table-warning' => $m->stock <= $m->reorder_level])>
                <td><input form="u{{ $m->id }}" name="name" value="{{ $m->name }}" class="form-control form-control-sm"></td>
                <td><input form="u{{ $m->id }}" name="unit" value="{{ $m->unit }}" class="form-control form-control-sm"></td>
                <td><input form="u{{ $m->id }}" name="stock" type="number" step="0.01" value="{{ $m->stock }}" class="form-control form-control-sm"></td>
                <td><input form="u{{ $m->id }}" name="reorder_level" type="number" step="0.01" value="{{ $m->reorder_level }}" class="form-control form-control-sm"></td>
                <td class="text-end">
                    <form id="u{{ $m->id }}" method="post" action="{{ route('materials.update', $m) }}" class="d-inline">@csrf @method('PUT')<button class="btn btn-sm btn-outline-primary">Save</button></form>
                    <form method="post" action="{{ route('materials.destroy', $m) }}" class="d-inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
                </td>
            </tr>
        @endforeach
    </table>
    <p class="small text-muted">Highlighted rows are at or below their reorder level.</p>
    {{ $materials->links('pagination::bootstrap-5') }}
</x-app-layout>
