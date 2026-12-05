<x-app-layout>
    <x-slot name="header">{{ $user->exists ? 'Edit' : 'New' }} staff member</x-slot>
    <form method="post" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}" class="card card-body" style="max-width:600px">
        @csrf @if ($user->exists) @method('PUT') @endif
        <x-f name="name" :value="$user->name" required />
        <x-f name="email" type="email" :value="$user->email" required />
        <x-sel name="role" :options="array_combine(['admin','sales','designer','craftsman','accountant'], ['admin','sales','designer','craftsman','accountant'])" :value="$user->role" />
        <x-f name="phone" :value="$user->phone" />
        <x-f name="capacity" label="Capacity (craftsmen: max concurrent orders)" type="number" min="1" :value="$user->capacity ?? 3" />
        <x-f name="password" type="password" :label="$user->exists ? 'New password (leave blank to keep)' : 'Password'" />
        <button class="btn btn-primary">Save</button>
    </form>
</x-app-layout>
