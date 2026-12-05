<?php

namespace App\Http\Controllers;

use App\Models\{Invoice, Order, Payment, User};
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        if (! in_array($request->user()->role, ['admin', 'sales', 'accountant'])) {
            return redirect()->route('orders.index');
        }

        $months = collect(range(5, 0))->map(fn ($i) => now()->subMonths($i)->startOfMonth());
        $keys = $months->map->format('Y-m');
        $revenue = Payment::where('paid_at', '>=', $months->first())->get()
            ->groupBy(fn ($p) => $p->paid_at->format('Y-m'))->map->sum('amount');
        $orders = Order::where('created_at', '>=', $months->first())->get()
            ->groupBy(fn ($o) => $o->created_at->format('Y-m'))->map->count();
        $unpaid = Invoice::unpaid()->with('payments')->get();
        $crafts = User::where('role', 'craftsman')
            ->withCount(['craftOrders as active_orders' => fn ($q) => $q->active()])->get();

        return view('dashboard', [
            'today' => Order::whereDate('created_at', today())->count(),
            'active' => Order::active()->count(),
            'unpaidCount' => $unpaid->count(),
            'outstanding' => $unpaid->sum('balance'),
            'months' => $months->map->format('M Y')->all(),
            'revenue' => $keys->map(fn ($k) => (float) ($revenue[$k] ?? 0))->all(),
            'orderTrend' => $keys->map(fn ($k) => $orders[$k] ?? 0)->all(),
            'byMethod' => Payment::selectRaw('method, sum(amount) as total')->groupBy('method')->pluck('total', 'method'),
            'crafts' => $crafts,
        ]);
    }
}
