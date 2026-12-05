<?php

namespace App\Services;

use App\Models\OnlinePayment;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\{Cache, DB, Http};
use RuntimeException;

/** Thin wrapper around the Pesapal API 3.0. */
class Pesapal
{
    private function base(): string
    {
        return config('pesapal.env') === 'live' ? 'https://pay.pesapal.com/v3' : 'https://cybqa.pesapal.com/pesapalv3';
    }

    private function http(bool $auth = true): PendingRequest
    {
        $req = Http::baseUrl($this->base())->acceptJson()->asJson()->timeout(30);

        return $auth ? $req->withToken($this->token()) : $req;
    }

    /** Pesapal sometimes answers 200 with an "error" body (often with an empty message), so check both and name the code. */
    private function result($response): array
    {
        $json = $response->json() ?? [];
        if ($response->failed() || ! empty($json['error'])) {
            $err = $json['error'] ?? null;
            $msg = is_array($err)
                ? trim(($err['code'] ?? '').' '.($err['error_type'] ?? '').' '.($err['message'] ?? ''))
                : (string) ($err ?? $json['message'] ?? '');
            throw new RuntimeException('Pesapal error (HTTP '.$response->status().'): '.($msg !== '' ? $msg : substr($response->body(), 0, 200)));
        }

        return $json;
    }

    private function token(): string
    {
        return Cache::remember('pesapal_token_'.md5($this->base().config('pesapal.key')), 240, function () {
            $json = $this->result($this->http(false)->post('/api/Auth/RequestToken', [
                'consumer_key' => config('pesapal.key'),
                'consumer_secret' => config('pesapal.secret'),
            ]));
            if (empty($json['token'])) {
                throw new RuntimeException('Pesapal did not return a token.');
            }

            return $json['token'];
        });
    }

    /** Pesapal needs a registered notification (IPN) URL before it accepts orders. */
    private function ipnId(): string
    {
        $url = config('pesapal.ipn_url') ?: route('pesapal.ipn');

        return Cache::rememberForever('pesapal_ipn_'.md5($this->base().$url), function () use ($url) {
            $json = $this->result($this->http()->post('/api/URLSetup/RegisterIPN', ['url' => $url, 'ipn_notification_type' => 'GET']));

            return $json['ipn_id'] ?? throw new RuntimeException('Pesapal did not return an IPN id.');
        });
    }

    /** @return array{redirect_url:string, order_tracking_id:string} */
    public function submit(array $order): array
    {
        $json = $this->result($this->http()->post('/api/Transactions/SubmitOrderRequest', $order + [
            'currency' => config('pesapal.currency'),
            'callback_url' => route('pesapal.callback'),
            'notification_id' => $this->ipnId(),
        ]));
        if (empty($json['redirect_url']) || empty($json['order_tracking_id'])) {
            throw new RuntimeException('Pesapal did not return a payment page.');
        }

        return $json;
    }

    public function status(string $trackingId): array
    {
        return $this->result($this->http()->get('/api/Transactions/GetTransactionStatus', ['orderTrackingId' => $trackingId]));
    }

    /** Asks Pesapal for the result and, if completed, records exactly one Payment (safe to call repeatedly). */
    public function settle(OnlinePayment $op): OnlinePayment
    {
        if ($op->payment_id || ! $op->order_tracking_id) {
            return $op;
        }

        $s = $this->status($op->order_tracking_id);
        $status = strtolower($s['payment_status_description'] ?? 'pending');

        if ($status !== 'completed') {
            $op->update(['status' => $status]);

            return $op;
        }
        if (abs((float) ($s['amount'] ?? 0) - (float) $op->amount) > 0.01) {
            $op->update(['status' => 'amount mismatch']);

            return $op;
        }

        DB::transaction(function () use ($op, $s) {
            $row = OnlinePayment::lockForUpdate()->find($op->id);
            if ($row->payment_id) {
                return; // the callback and the IPN can arrive together
            }
            $payment = $row->invoice->payments()->create([
                'recorded_by' => $row->user_id,
                'amount' => $row->amount,
                'method' => 'pesapal',
                'reference' => $s['confirmation_code'] ?? $row->order_tracking_id,
                'paid_at' => today()->toDateString(),
            ]);
            $row->update(['status' => 'completed', 'payment_id' => $payment->id]);
        });

        return $op->refresh();
    }
}
