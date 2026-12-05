<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('online_payments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('invoice_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained();
            $t->string('merchant_reference')->unique();
            $t->string('order_tracking_id')->nullable();
            $t->decimal('amount', 12, 2);
            $t->string('status')->default('pending');
            $t->unsignedBigInteger('payment_id')->nullable(); // set once recorded in payments
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('online_payments');
    }
};
