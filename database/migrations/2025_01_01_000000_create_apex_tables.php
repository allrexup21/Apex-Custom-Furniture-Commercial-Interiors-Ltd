<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('client')->index();
            $t->string('phone')->nullable();
            $t->unsignedTinyInteger('capacity')->default(3); // max concurrent orders (craftsmen)
        });

        Schema::create('clients', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // portal login
            $t->string('name');
            $t->string('company')->nullable();
            $t->string('email')->nullable();
            $t->string('phone')->nullable();
            $t->string('address')->nullable();
            $t->timestamps();
        });

        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->string('description')->nullable();
            $t->timestamps();
        });

        Schema::create('materials', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('unit')->default('pcs');
            $t->decimal('stock', 10, 2)->default(0);
            $t->decimal('reorder_level', 10, 2)->default(0);
            $t->timestamps();
        });

        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->constrained();
            $t->foreignId('material_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name');
            $t->decimal('price', 12, 2);
            $t->decimal('material_per_unit', 8, 2)->default(0);
            $t->timestamps();
        });

        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('order_number')->nullable()->unique();
            $t->foreignId('client_id')->constrained();
            $t->foreignId('product_id')->constrained();
            $t->foreignId('created_by')->constrained('users');
            $t->foreignId('craftsman_id')->nullable()->constrained('users');
            $t->foreignId('designer_id')->nullable()->constrained('users');
            $t->unsignedInteger('quantity');
            $t->decimal('total', 12, 2);
            $t->text('specifications')->nullable();
            $t->string('status')->default('Pending Design')->index();
            $t->date('start_date');
            $t->date('due_date');
            $t->timestamps();
        });

        Schema::create('design_revisions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained();
            $t->text('note');
            $t->string('file_path')->nullable();
            $t->timestamps();
        });

        Schema::create('invoices', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->unique()->constrained();
            $t->string('number')->unique();
            $t->decimal('amount', 12, 2);
            $t->date('due_date');
            $t->timestamps();
        });

        Schema::create('payments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('invoice_id')->constrained()->cascadeOnDelete();
            $t->foreignId('recorded_by')->constrained('users');
            $t->decimal('amount', 12, 2);
            $t->string('method');
            $t->string('reference')->nullable();
            $t->date('paid_at');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['payments', 'invoices', 'design_revisions', 'orders', 'products', 'materials', 'categories', 'clients'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['role', 'phone', 'capacity']));
    }
};
