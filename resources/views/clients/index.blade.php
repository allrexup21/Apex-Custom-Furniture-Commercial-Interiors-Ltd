<x-app-layout>
    <x-slot name="header">Clients</x-slot>
    <form class="row g-2 mb-3">
        <div class="col-auto"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Name, company, email, phone"></div>
        <div class="col-auto"><button class="btn btn-outline-secondary">Search</button> <a class="btn btn-primary" href="{{ route('clients.create') }}">New client</a></div>
    </form>
    <table class="table table-sm bg-white">
        <tr><th>Name</th><th>Company</th><th>Email</th><th>Phone</th><th>Orders</th><th>Portal</th><th></th></tr>
        @foreach ($clients as $c)
            <tr><td>{{ $c->name }}</td><td>{{ $c->company }}</td><td>{{ $c->email }}</td><td>{{ $c->phone }}</td><td>{{ $c->orders_count }}</td><td>{{ $c->user_id ? 'Yes' : '—' }}</td>
                <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('clients.edit', $c) }}">Edit</a>
                    @if (auth()->user()->role === 'admin')
                        <form method="post" action="{{ route('clients.destroy', $c) }}" class="d-inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
                    @endif</td></tr>
        @endforeach
    </table>
    {{ $clients->links('pagination::bootstrap-5') }}
</x-app-layout>
