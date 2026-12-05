<x-app-layout>
    <x-slot name="header">Products</x-slot>
    <form method="post" action="{{ route('products.store') }}" class="row g-2 mb-3">@csrf
        <div class="col"><input name="name" class="form-control" placeholder="Name" required></div>
        <div class="col"><select name="category_id" class="form-select">@foreach ($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
        <div class="col"><select name="material_id" class="form-select"><option value="">No material</option>@foreach ($materials as $m)<option value="{{ $m->id }}">{{ $m->name }}</option>@endforeach</select></div>
        <div class="col"><input name="price" type="number" step="0.01" class="form-control" placeholder="Price" required></div>
        <div class="col"><input name="material_per_unit" type="number" step="0.01" class="form-control" placeholder="Material per unit" value="0"></div>
        <div class="col-auto"><button class="btn btn-primary">Add</button></div>
    </form>
    <form class="row g-2 mb-3"><div class="col-auto"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search"></div><div class="col-auto"><button class="btn btn-outline-secondary">Search</button></div></form>
    <table class="table table-sm bg-white">
        <tr><th>Name</th><th>Category</th><th>Material</th><th>Price</th><th>Material / unit</th><th></th></tr>
        @foreach ($products as $p)
            <tr>
                <td><input form="u{{ $p->id }}" name="name" value="{{ $p->name }}" class="form-control form-control-sm"></td>
                <td><select form="u{{ $p->id }}" name="category_id" class="form-select form-select-sm">@foreach ($categories as $c)<option value="{{ $c->id }}" @selected($c->id == $p->category_id)>{{ $c->name }}</option>@endforeach</select></td>
                <td><select form="u{{ $p->id }}" name="material_id" class="form-select form-select-sm"><option value="">None</option>@foreach ($materials as $m)<option value="{{ $m->id }}" @selected($m->id == $p->material_id)>{{ $m->name }}</option>@endforeach</select></td>
                <td><input form="u{{ $p->id }}" name="price" type="number" step="0.01" value="{{ $p->price }}" class="form-control form-control-sm"></td>
                <td><input form="u{{ $p->id }}" name="material_per_unit" type="number" step="0.01" value="{{ $p->material_per_unit }}" class="form-control form-control-sm"></td>
                <td class="text-end">
                    <form id="u{{ $p->id }}" method="post" action="{{ route('products.update', $p) }}" class="d-inline">@csrf @method('PUT')<button class="btn btn-sm btn-outline-primary">Save</button></form>
                    <form method="post" action="{{ route('products.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
                </td>
            </tr>
        @endforeach
    </table>
    {{ $products->links('pagination::bootstrap-5') }}
</x-app-layout>
