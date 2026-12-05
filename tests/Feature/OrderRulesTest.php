<?php

namespace Tests\Feature;

use App\Models\{Client, Order, Product, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderRulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_material_and_capacity_are_enforced(): void
    {
        $this->seed();
        $craftsman = User::where('role', 'craftsman')->first();
        $craftsman->update(['capacity' => 1]);
        $product = Product::first();

        $this->assertSame([], Order::problems($product->id, 1, $craftsman->id, '2030-01-01', '2030-01-10'));
        $this->assertNotEmpty(Order::problems($product->id, 1000, null, null, null), 'stock shortage must be reported');

        Order::create([
            'client_id' => Client::first()->id, 'product_id' => $product->id, 'created_by' => $craftsman->id,
            'craftsman_id' => $craftsman->id, 'quantity' => 1, 'total' => 1200, 'status' => 'In Production',
            'start_date' => '2030-01-05', 'due_date' => '2030-01-08',
        ]);

        $this->assertNotEmpty(Order::problems($product->id, 1, $craftsman->id, '2030-01-01', '2030-01-10'), 'overlap at capacity must be reported');
        $this->assertSame([], Order::problems($product->id, 1, $craftsman->id, '2030-02-01', '2030-02-10'), 'later dates are free');
    }

    public function test_client_cannot_open_staff_pages_or_other_orders(): void
    {
        $this->seed();
        $client = User::where('role', 'client')->first();

        $this->actingAs($client)->get('/users')->assertForbidden();
        $this->actingAs($client)->get('/orders/create')->assertForbidden();
        $this->actingAs($client)->get('/orders')->assertOk();
    }
}
