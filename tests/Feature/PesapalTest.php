<?php

namespace Tests\Feature;

use App\Models\{Invoice, OnlinePayment, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PesapalTest extends TestCase
{
    use RefreshDatabase;

    public function test_completed_payment_is_recorded_once(): void
    {
        $this->seed();
        config(['pesapal.key' => 'k', 'pesapal.secret' => 's']);
        Http::fake([
            '*/api/Auth/RequestToken' => Http::response(['token' => 't']),
            '*/api/Transactions/GetTransactionStatus*' => Http::response(['payment_status_description' => 'Completed', 'amount' => 100, 'confirmation_code' => 'ABC']),
        ]);

        $invoice = Invoice::unpaid()->doesntHave('payments')->first();
        OnlinePayment::create([
            'invoice_id' => $invoice->id, 'user_id' => User::where('role', 'client')->first()->id,
            'merchant_reference' => 'R1', 'order_tracking_id' => 'T1', 'amount' => 100,
        ]);

        $this->get('/pesapal/callback?OrderTrackingId=T1&OrderMerchantReference=R1')->assertRedirect();
        $this->get('/pesapal/callback?OrderTrackingId=T1&OrderMerchantReference=R1')->assertRedirect();

        $this->assertSame(1, $invoice->payments()->count());
        $this->assertSame('ABC', $invoice->payments()->first()->reference);
    }
}
