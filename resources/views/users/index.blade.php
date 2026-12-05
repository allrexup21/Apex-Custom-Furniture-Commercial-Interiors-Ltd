<x-app-layout>
    <x-slot name="header">Staff</x-slot>
    <form class="row g-2 mb-3">
        <div class="col-auto"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Name or email"></div>
        <div class="col-auto"><select name="role" class="form-select"><option value="">All roles</option>@foreach (['admin','sales','designer','craftsman','accountant'] as $r)<option @selected(request('role') === $r)>{{ $r }}</option>@endforeach</select></div>
        <div class="col-auto"><button class="btn btn-outline-secondary">Filter</button> <a class="btn btn-primary" href="{{ route('users.create') }}">New staff</a></div>
    </form>
    <table class="table table-sm bg-white">
        <tr><th>Name</th><th>Email</th><th>Role</th><th>Phone</th><th>Capacity</th><th></th></tr>
        @foreach ($users as $u)
            <tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->role }}</td><td>{{ $u->phone }}</td><td>{{ $u->role === 'craftsman' ? $u->capacity : '' }}</td>
                <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('users.edit', $u) }}">Edit</a>
                    <form method="post" action="{{ route('users.destroy', $u) }}" class="d-inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
        @endforeach
    </table>
    {{ $users->links('pagination::bootstrap-5') }}
</x-app-layout>
