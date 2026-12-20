<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // All money values are whole TZS (unsigned big integers) to avoid rounding errors.
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->timestamps();
        });

        Schema::create('suppliers', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('phone', 30)->nullable();
            $t->string('email')->nullable();
            $t->string('address')->nullable();
            $t->timestamps();
        });

        Schema::create('customers', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('phone', 30)->nullable();
            $t->string('email')->nullable();
            $t->timestamps();
        });

        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $t->string('sku', 50)->unique();
            $t->string('name');
            $t->unsignedBigInteger('cost_price')->default(0);
            $t->unsignedBigInteger('selling_price')->default(0);
            $t->integer('stock_qty')->default(0);
            $t->unsignedInteger('reorder_level')->default(5);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->softDeletes();
            $t->index('name');
        });

        Schema::create('purchases', function (Blueprint $t) {
            $t->id();
            $t->string('reference', 40)->unique();
            $t->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('user_id')->constrained();
            $t->date('purchase_date');
            $t->unsignedBigInteger('total')->default(0);
            $t->string('notes')->nullable();
            $t->timestamps();
        });

        Schema::create('purchase_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('purchase_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained();
            $t->unsignedInteger('quantity');
            $t->unsignedBigInteger('unit_cost');
            $t->unsignedBigInteger('subtotal');
        });

        Schema::create('sales', function (Blueprint $t) {
            $t->id();
            $t->string('invoice_no', 40)->unique();
            $t->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('user_id')->constrained();
            $t->string('payment_method', 20)->default('cash'); // cash | mobile | card | credit
            $t->unsignedBigInteger('subtotal')->default(0);
            $t->unsignedBigInteger('discount')->default(0);
            $t->unsignedBigInteger('total')->default(0);
            $t->unsignedBigInteger('cost_total')->default(0);
            $t->unsignedBigInteger('amount_paid')->default(0);
            $t->date('sale_date')->index();
            $t->string('notes')->nullable();
            $t->timestamps();
        });

        Schema::create('sale_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('sale_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained();
            $t->unsignedInteger('quantity');
            $t->unsignedBigInteger('unit_price');
            $t->unsignedBigInteger('unit_cost'); // cost at the moment of sale: keeps old profit correct
            $t->unsignedBigInteger('subtotal');
            $t->unsignedInteger('returned_qty')->default(0);
        });

        Schema::create('sale_returns', function (Blueprint $t) {
            $t->id();
            $t->foreignId('sale_id')->constrained()->cascadeOnDelete();
            $t->foreignId('sale_item_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained();
            $t->unsignedInteger('quantity');
            $t->unsignedBigInteger('refund_amount');
            $t->unsignedBigInteger('cost_amount');
            $t->string('reason')->nullable();
            $t->date('return_date')->index();
            $t->timestamps();
        });

        Schema::create('stock_movements', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('type', 20); // purchase | sale | return | adjustment
            $t->integer('quantity'); // signed: + in, - out
            $t->integer('balance_after');
            $t->string('reference')->nullable();
            $t->timestamps();
            $t->index(['product_id', 'created_at']);
        });

        Schema::create('expenses', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained();
            $t->string('category', 60);
            $t->string('description')->nullable();
            $t->unsignedBigInteger('amount');
            $t->date('expense_date')->index();
            $t->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('action', 30);
            $t->string('auditable_type', 60);
            $t->unsignedBigInteger('auditable_id')->nullable();
            $t->json('old_values')->nullable();
            $t->json('new_values')->nullable();
            $t->string('ip_address', 45)->nullable();
            $t->timestamps();
            $t->index(['auditable_type', 'auditable_id']);
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->string('key')->primary();
            $t->text('value')->nullable();
        });
    }

    public function down(): void
    {
        foreach (['settings', 'audit_logs', 'expenses', 'stock_movements', 'sale_returns', 'sale_items', 'sales',
                  'purchase_items', 'purchases', 'products', 'customers', 'suppliers', 'categories'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
