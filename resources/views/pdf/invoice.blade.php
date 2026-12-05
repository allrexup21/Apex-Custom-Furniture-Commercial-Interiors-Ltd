<html><head><meta charset="utf-8"><style>body{font-family:DejaVu Sans,sans-serif;font-size:12px}th{background:#eee;text-align:left}.r{text-align:right}</style></head><body>
<h2>Apex Custom Furniture &amp; Commercial Interiors Ltd</h2>
<h3>Invoice {{ $invoice->number }}</h3>
<p>Client: {{ $invoice->order->client->name }}<br>Order: {{ $invoice->order->order_number }} — {{ $invoice->order->product->name }} × {{ $invoice->order->quantity }}<br>Due: {{ $invoice->due_date->toDateString() }}</p>
<table border="1" cellspacing="0" cellpadding="4" width="100%">
<tr><th>Description</th><th class="r">Amount</th></tr>
<tr><td>{{ $invoice->order->product->name }} × {{ $invoice->order->quantity }}</td><td class="r">{{ number_format($invoice->amount, 2) }}</td></tr>
@foreach ($invoice->payments as $p)<tr><td>Payment {{ $p->paid_at->toDateString() }} ({{ $p->method }})</td><td class="r">-{{ number_format($p->amount, 2) }}</td></tr>@endforeach
<tr><th>Balance due</th><th class="r">{{ number_format($invoice->balance, 2) }}</th></tr>
</table></body></html>
