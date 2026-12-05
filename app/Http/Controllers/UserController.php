<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    const STAFF = ['admin', 'sales', 'designer', 'craftsman', 'accountant'];

    public function index(Request $r)
    {
        $users = User::where('role', '!=', 'client')
            ->when($r->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('name', 'like', "%$s%")->orWhere('email', 'like', "%$s%")))
            ->when($r->role, fn ($q, $s) => $q->where('role', $s))
            ->orderBy('name')->paginate(10)->withQueryString();

        return view('users.index', compact('users'));
    }

    public function create() { return view('users.form', ['user' => new User]); }

    public function store(Request $r)
    {
        User::create($this->valid($r, new User));

        return redirect()->route('users.index')->with('ok', 'Staff member created.');
    }

    public function edit(User $user) { return view('users.form', compact('user')); }

    public function update(Request $r, User $user)
    {
        $v = $this->valid($r, $user);
        if (! $r->filled('password')) {
            unset($v['password']);
        }
        $user->update($v);

        return redirect()->route('users.index')->with('ok', 'Staff member updated.');
    }

    public function destroy(Request $r, User $user)
    {
        abort_if($user->is($r->user()), 403);
        try {
            $user->delete();
        } catch (QueryException) {
            return back()->withErrors('This person has orders and cannot be deleted.');
        }

        return back()->with('ok', 'Deleted.');
    }

    private function valid(Request $r, User $user): array
    {
        return array_merge($r->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'role' => ['required', Rule::in(self::STAFF)],
            'phone' => 'nullable|string|max:50',
            'capacity' => 'nullable|integer|min:1|max:50',
            'password' => [$user->exists ? 'nullable' : 'required', 'min:8'],
        ]), ['capacity' => $r->capacity ?: 3]);
    }
}
