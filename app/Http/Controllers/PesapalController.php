<?php

namespace App\Http\Controllers;

use App\Models\{Invoice, OnlinePayment};
use App\Services\Pesapal;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PesapalController extends Controller
{
    public function pay(Request $r, Invoice $invoice, Pesapal $pesapal)
    {
        abort_unless($invoice->order->canBeSeenBy($r->user()), 403);
        $v = $r->validate(['amount' => 'required|numeric|min:1']);
        if (round($v['amount'], 2) > $invoice->balance) {
            return back()->withErrors("Amount exceeds the balance of {$invoice->balance}.");
        }

        $client = $invoice->order->client;
        $email = $client->email ?: $r->user()->email;
        [$first, $last] = array_pad(explode(' ', trim($client->name), 2), 2, '');

        $op = OnlinePayment::create([
            'invoice_id' => $invoice->id, 'user_id' => $r->user()->id, 'amount' => $v['amount'],
            'merchant_reference' => 'APX'.$invoice->id.'-'.Str::upper(Str::random(10)),
        ]);

        try {
            $res = $pesapal->submit([
                'id' => $op->merchant_reference,
                'amount' => round($v['amount'], 2),
                'description' => "Invoice {$invoice->number}",
                'billing_address' => [
                    'email_address' => $email, 'phone_number' => $client->phone, 'country_code' => config('pesapal.country'),
                    'first_name' => $first, 'last_name' => $last,
                ],
            ]);
        } catch (\Throwable $e) {
            report($e);
            $op->update(['status' => 'failed']);

            return back()->withErrors('Could not start the Pesapal payment. '.Str::limit($e->getMessage(), 200));
        }

        $op->update(['order_tracking_id' => $res['order_tracking_id']]);

        return redirect()->away($res['redirect_url']);
    }

    /** Pesapal sends the customer's browser back here after paying. */
    public function callback(Request $r, Pesapal $pesapal)
    {
        $op = OnlinePayment::where('merchant_reference', $r->OrderMerchantReference)->firstOrFail();
        $op->order_tracking_id ??= $r->OrderTrackingId;

        return $this->settleAndRedirect($op, $pesapal);
    }

    /** Manual re-check, useful when the IPN cannot reach a local XAMPP install. */
    public function check(Request $r, OnlinePayment $onlinePayment, Pesapal $pesapal)
    {
        abort_unless($onlinePayment->invoice->order->canBeSeenBy($r->user()), 403);

        return $this->settleAndRedirect($onlinePayment, $pesapal);
    }

    /** Server-to-server notification from Pesapal (needs a public URL). */
    public function ipn(Request $r, Pesapal $pesapal)
    {
        if ($op = OnlinePayment::where('merchant_reference', $r->OrderMerchantReference)->first()) {
            $op->order_tracking_id ??= $r->OrderTrackingId;
            $pesapal->settle($op);
        }

        return response()->json([
            'orderNotificationType' => $r->OrderNotificationType, 'orderTrackingId' => $r->OrderTrackingId,
            'orderMerchantReference' => $r->OrderMerchantReference, 'status' => 200,
        ]);
    }

    private function settleAndRedirect(OnlinePayment $op, Pesapal $pesapal)
    {
        try {
            $op = $pesapal->settle($op);
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('invoices.show', $op->invoice_id)->withErrors('Could not confirm the payment yet. Use "Check status" in a moment.');
        }
        $to = redirect()->route('invoices.show', $op->invoice_id);

        return $op->status === 'completed'
            ? $to->with('ok', 'Payment received — thank you.')
            : $to->withErrors("Payment status: {$op->status}. If you have already paid, use \"Check status\" in a moment.");
    }
}
