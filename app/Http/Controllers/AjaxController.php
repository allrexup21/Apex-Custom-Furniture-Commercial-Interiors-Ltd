<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class AjaxController extends Controller
{
    /** Live material + craftsman-capacity check used by the order form. */
    public function availability(Request $r)
    {
        $v = $r->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'craftsman_id' => 'nullable|exists:users,id',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date',
        ]);

        $problems = Order::problems($v['product_id'], $v['quantity'], $v['craftsman_id'] ?? null, $v['start_date'] ?? null, $v['due_date'] ?? null);

        return response()->json(['ok' => ! $problems, 'problems' => $problems]);
    }
}
