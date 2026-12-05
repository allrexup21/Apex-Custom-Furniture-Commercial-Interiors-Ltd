<?php

namespace App\Http\Controllers;

use App\Models\{Invoice, Order};
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $r)
    {
        $invoices = Invoice::with(['order.client', 'payments'])
            ->whereHas('order', fn ($q) => $q->visibleTo($r->user()))
            ->when($r->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('number', 'like', "%$s%")
                ->orWhereHas('order', fn ($o) => $o->where('order_number', 'like', "%$s%")
                    ->orWhereHas('client', fn ($c) => $c->where('name', 'like', "%$s%")))))
            ->when($r->status === 'unpaid', fn ($q) => $q->unpaid())
            ->latest()->paginate(10)->withQueryString();

        return view('invoices.index', compact('invoices'));
    }

    public function store(Request $r, Order $order)
    {
        $v = $r->validate(['due_date' => 'required|date']);
        if ($order->invoice) {
            return back()->withErrors('This order already has an invoice.');
        }
        $invoice = $order->invoice()->create([
            'number' => 'INV-'.str_pad($order->id, 5, '0', STR_PAD_LEFT),
            'amount' => $order->total,
            'due_date' => $v['due_date'],
        ]);

        return redirect()->route('invoices.show', $invoice)->with('ok', 'Invoice generated.');
    }

    public function show(Request $r, Invoice $invoice)
    {
        $this->authorizeView($r, $invoice);
        $invoice->load(['order.client', 'payments']);

        return view('invoices.show', compact('invoice'));
    }

    public function pdf(Request $r, Invoice $invoice)
    {
        $this->authorizeView($r, $invoice);
        $invoice->load(['order.client', 'order.product', 'payments']);

        return Pdf::loadView('pdf.invoice', compact('invoice'))->download($invoice->number.'.pdf');
    }

    private function authorizeView(Request $r, Invoice $invoice): void
    {
        abort_unless($invoice->order->canBeSeenBy($r->user()), 403);
    }
}
