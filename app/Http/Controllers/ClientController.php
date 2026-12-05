<?php

namespace App\Http\Controllers;

use App\Models\{Client, User};
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class ClientController extends Controller
{
    public function index(Request $r)
    {
        $clients = Client::withCount('orders')
            ->when($r->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('name', 'like', "%$s%")
                ->orWhere('company', 'like', "%$s%")->orWhere('email', 'like', "%$s%")->orWhere('phone', 'like', "%$s%")))
            ->orderBy('name')->paginate(10)->withQueryString();

        return view('clients.index', compact('clients'));
    }

    public function create() { return view('clients.form', ['client' => new Client]); }

    public function store(Request $r)
    {
        $this->save($r, new Client);

        return redirect()->route('clients.index')->with('ok', 'Client saved.');
    }

    public function edit(Client $client) { return view('clients.form', compact('client')); }

    public function update(Request $r, Client $client)
    {
        $this->save($r, $client);

        return redirect()->route('clients.index')->with('ok', 'Client updated.');
    }

    public function destroy(Client $client)
    {
        try {
            $client->delete();
        } catch (QueryException) {
            return back()->withErrors('This client has orders and cannot be deleted.');
        }

        return back()->with('ok', 'Deleted.');
    }

    /** Saves the client; a password creates/updates the client's portal login (needs an email). */
    private function save(Request $r, Client $client): void
    {
        $v = $r->validate([
            'name' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'email' => [$r->filled('password') ? 'required' : 'nullable', 'email', Rule::unique('users', 'email')->ignore($client->user_id)],
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:255',
            'password' => 'nullable|min:8',
        ]);

        $client->fill(Arr::except($v, 'password'))->save();

        if (! empty($v['password'])) {
            $user = $client->user ?? new User(['role' => 'client']);
            $user->fill(['name' => $v['name'], 'email' => $v['email'], 'password' => $v['password']])->save();
            $client->update(['user_id' => $user->id]);
        }
    }
}
