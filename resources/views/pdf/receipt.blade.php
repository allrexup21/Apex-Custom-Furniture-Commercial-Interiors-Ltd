<html><head><meta charset="utf-8"><style>body{font-family:DejaVu Sans,sans-serif;font-size:12px}th{background:#eee;text-align:left}.r{text-align:right}</style></head><body>
<h2>Apex Custom Furniture &amp; Commercial Interiors Ltd</h2>
<h3>Payment receipt #{{ $payment->id }}</h3>
<p>Received from: {{ $payment->invoice->order->client->name }}<br>Invoice: {{ $payment->invoice->number }}<br>Date: {{ $payment->paid_at->toDateString() }}<br>Method: {{ $payment->method }} {{ $payment->reference ? '('.$payment->reference.')' : '' }}</p>
<p><b>Amount received: {{ number_format($payment->amount, 2) }}</b><br>Invoice balance after all payments: {{ number_format($payment->invoice->balance, 2) }}</p>
</body></html>
