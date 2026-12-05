<?php

namespace App\Http\Controllers;

use App\Models\{Invoice, Order};
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index() { return view('reports.index'); }

    public function export(Request $r, string $type, string $format)
    {
        [$title, $head, $rows] = match ($type) {
            'daily-sales' => $this->dailySales($r->date ?: today()->toDateString()),
            'pipeline' => $this->pipeline(),
            'unpaid' => $this->unpaid(),
        };

        if ($format === 'csv') {
            return response()->streamDownload(function () use ($head, $rows) {
                $f = fopen('php://output', 'w');
                fputcsv($f, $head, ',', '"', '');
                foreach ($rows as $row) {
                    fputcsv($f, $row, ',', '"', '');
                }
                fclose($f);
            }, "$type.csv", ['Content-Type' => 'text/csv']);
        }

        if ($format === 'pdf') {
            return Pdf::loadView('pdf.report', compact('title', 'head', 'rows'))->download("$type.pdf");
        }

        return view('reports.show', compact('title', 'head', 'rows'));
    }

    private function dailySales(string $date): array
    {
        $rows = Order::with(['client', 'product'])->whereDate('created_at', $date)->get()
            ->map(fn ($o) => [$o->order_number, $o->client->name, $o->product->name, $o->quantity, number_format($o->total, 2), $o->status])->all();

        return ["Daily sales — $date", ['Order', 'Client', 'Product', 'Qty', 'Total', 'Status'], $rows];
    }

    private function pipeline(): array
    {
        $rows = Order::with(['client', 'craftsman'])->where('status', '!=', 'Delivered')->get()
            ->sortBy(fn ($o) => array_search($o->status, Order::STAGES))
            ->map(fn ($o) => [$o->status, $o->order_number, $o->client->name, $o->craftsman?->name, $o->due_date->toDateString()])->values()->all();

        return ['Production pipeline', ['Stage', 'Order', 'Client', 'Craftsman', 'Due'], $rows];
    }

    // shortcut: loads all unpaid invoices into memory; paginate/chunk if it grows past a few thousand rows.
    private function unpaid(): array
    {
        $rows = Invoice::unpaid()->with(['order.client', 'payments'])->get()
            ->map(fn ($i) => [$i->number, $i->order->client->name, number_format($i->amount, 2), number_format($i->paid, 2), number_format($i->balance, 2), $i->due_date->toDateString()])->all();

        return ['Unpaid invoices', ['Invoice', 'Client', 'Amount', 'Paid', 'Balance', 'Due'], $rows];
    }
}
