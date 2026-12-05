<x-app-layout>
    <x-slot name="header">{{ $client->exists ? 'Edit' : 'New' }} client</x-slot>
    <form method="post" action="{{ $client->exists ? route('clients.update', $client) : route('clients.store') }}" class="card card-body" style="max-width:600px">
        @csrf @if ($client->exists) @method('PUT') @endif
        <x-f name="name" :value="$client->name" required />
        <x-f name="company" :value="$client->company" />
        <x-f name="email" type="email" :value="$client->email" />
        <x-f name="phone" :value="$client->phone" />
        <x-f name="address" :value="$client->address" />
        <x-f name="password" type="password" :label="$client->user_id ? 'Portal password (leave blank to keep)' : 'Portal password (optional — creates a login using the email above)'" />
        <button class="btn btn-primary">Save</button>
    </form>
</x-app-layout>
