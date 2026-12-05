<?php

namespace App\Http\Controllers;

use App\Models\{Invoice, Payment};
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $r)
    {
        $payments = Payment::with('invoice.order.client')
            ->when($r->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('reference', 'like', "%$s%")
                ->orWhereHas('invoice', fn ($i) => $i->where('number', 'like', "%$s%")
                    ->orWhereHas('order.client', fn ($c) => $c->where('name', 'like', "%$s%")))))
            ->when($r->from, fn ($q, $d) => $q->whereDate('paid_at', '>=', $d))
            ->when($r->to, fn ($q, $d) => $q->whereDate('paid_at', '<=', $d))
            ->latest('paid_at')->paginate(15)->withQueryString();

        return view('payments.index', compact('payments'));
    }

    public function store(Request $r, Invoice $invoice)
    {
        $v = $r->validate([
            'amount' => 'required|numeric|min:0.01',
            'method' => 'required|in:cash,bank,mobile_money,card',
            'reference' => 'nullable|string|max:100',
            'paid_at' => 'required|date',
        ]);
        if (round($v['amount'], 2) > $invoice->balance) {
            return back()->withInput()->withErrors("Amount exceeds the balance of {$invoice->balance}.");
        }
        $invoice->payments()->create($v + ['recorded_by' => $r->user()->id]);

        return back()->with('ok', 'Payment recorded.');
    }

    public function receipt(Request $r, Payment $payment)
    {
        $payment->load('invoice.order.client', 'invoice.payments');
        abort_unless($payment->invoice->order->canBeSeenBy($r->user()), 403);

        return Pdf::loadView('pdf.receipt', compact('payment'))->download("receipt-{$payment->id}.pdf");
    }
}
