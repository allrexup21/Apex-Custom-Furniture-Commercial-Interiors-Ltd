<x-app-layout>
    <x-slot name="header">Product categories</x-slot>
    <form method="post" action="{{ route('categories.store') }}" class="row g-2 mb-3">@csrf
        <div class="col"><input name="name" class="form-control" placeholder="Name" required></div>
        <div class="col"><input name="description" class="form-control" placeholder="Description"></div>
        <div class="col-auto"><button class="btn btn-primary">Add</button></div>
    </form>
    <table class="table table-sm bg-white">
        <tr><th>Name</th><th>Description</th><th>Products</th><th></th></tr>
        @foreach ($categories as $c)
            <tr>
                <td><input form="u{{ $c->id }}" name="name" value="{{ $c->name }}" class="form-control form-control-sm"></td>
                <td><input form="u{{ $c->id }}" name="description" value="{{ $c->description }}" class="form-control form-control-sm"></td>
                <td>{{ $c->products_count }}</td>
                <td class="text-end">
                    <form id="u{{ $c->id }}" method="post" action="{{ route('categories.update', $c) }}" class="d-inline">@csrf @method('PUT')<button class="btn btn-sm btn-outline-primary">Save</button></form>
                    <form method="post" action="{{ route('categories.destroy', $c) }}" class="d-inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
                </td>
            </tr>
        @endforeach
    </table>
</x-app-layout>
