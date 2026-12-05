<?php

namespace App\Http\Controllers;

use App\Models\{Client, DesignRevision, Order, Product, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Storage};
use Illuminate\Validation\{Rule, ValidationException};

class OrderController extends Controller
{
    public function index(Request $r)
    {
        $orders = Order::with(['client', 'product', 'craftsman'])->visibleTo($r->user())
            ->when($r->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('order_number', 'like', "%$s%")
                ->orWhereHas('client', fn ($c) => $c->where('name', 'like', "%$s%")->orWhere('company', 'like', "%$s%"))))
            ->when($r->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()->paginate(10)->withQueryString();

        return view('orders.index', compact('orders'));
    }

    public function create() { return view('orders.form', $this->formData(new Order)); }

    public function edit(Order $order) { return view('orders.form', $this->formData($order)); }

    public function store(Request $r)
    {
        $v = $r->validate($this->rules() + [
            'client_id' => 'required|exists:clients,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $order = DB::transaction(function () use ($v, $r) {
            $product = Product::findOrFail($v['product_id']);
            if ($product->material_id) {
                \App\Models\Material::lockForUpdate()->find($product->material_id); // serialise stock checks
            }
            if ($p = Order::problems($product->id, $v['quantity'], $v['craftsman_id'], $v['start_date'], $v['due_date'])) {
                throw ValidationException::withMessages(['capacity' => $p]);
            }

            $o = Order::create($v + ['created_by' => $r->user()->id, 'total' => $product->price * $v['quantity']]);
            $o->update(['order_number' => 'ORD-'.str_pad($o->id, 5, '0', STR_PAD_LEFT)]);
            $product->material?->decrement('stock', $product->material_per_unit * $v['quantity']);

            return $o;
        });

        return redirect()->route('orders.show', $order)->with('ok', 'Order created.');
    }

    // shortcut: client/product/quantity are fixed after creation; stock is only deducted once. Create a new order to change them.
    public function update(Request $r, Order $order)
    {
        $v = $r->validate($this->rules());
        if ($p = Order::problems(null, 0, $v['craftsman_id'], $v['start_date'], $v['due_date'], $order->id)) {
            return back()->withInput()->withErrors(['capacity' => $p]);
        }
        $order->update($v);

        return redirect()->route('orders.show', $order)->with('ok', 'Order updated.');
    }

    public function show(Request $r, Order $order)
    {
        abort_unless($order->canBeSeenBy($r->user()), 403);
        $order->load(['client', 'product.material', 'craftsman', 'designer', 'revisions.user', 'invoice.payments']);

        return view('orders.show', compact('order'));
    }

    public function status(Request $r, Order $order)
    {
        abort_unless($order->canBeSeenBy($r->user()), 403);
        $order->update($r->validate(['status' => ['required', Rule::in(Order::STAGES)]]));

        return back()->with('ok', 'Stage updated.');
    }

    public function revise(Request $r, Order $order)
    {
        abort_unless($order->canBeSeenBy($r->user()), 403);
        $v = $r->validate(['note' => 'required|string', 'file' => 'nullable|file|max:10240|mimes:pdf,png,jpg,jpeg,zip,dwg']);
        $order->revisions()->create([
            'user_id' => $r->user()->id,
            'note' => $v['note'],
            'file_path' => $r->file('file')?->store('designs'),
        ]);

        return back()->with('ok', 'Design revision added.');
    }

    public function download(Request $r, DesignRevision $revision)
    {
        abort_unless($revision->file_path && $revision->order->canBeSeenBy($r->user()), 403);

        return Storage::download($revision->file_path);
    }

    public function workload()
    {
        $crafts = User::where('role', 'craftsman')
            ->with(['craftOrders' => fn ($q) => $q->active()->with('client')->orderBy('due_date')])->get();

        return view('orders.workload', compact('crafts'));
    }

    private function rules(): array
    {
        return [
            'craftsman_id' => ['required', Rule::exists('users', 'id')->where('role', 'craftsman')],
            'designer_id' => ['nullable', Rule::exists('users', 'id')->where('role', 'designer')],
            'start_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:start_date',
            'specifications' => 'nullable|string',
        ];
    }

    private function formData(Order $order): array
    {
        return [
            'order' => $order,
            'clients' => Client::orderBy('name')->get(),
            'products' => Product::orderBy('name')->get(),
            'crafts' => User::where('role', 'craftsman')->orderBy('name')->get(),
            'designers' => User::where('role', 'designer')->orderBy('name')->get(),
        ];
    }
}
