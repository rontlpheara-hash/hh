<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->boolean('is_active')->default(true)->after('role');
        });

        Schema::table('products', function (Blueprint $table): void {
            $table->decimal('cost_price_usd', 12, 2)->default(0)->after('name');
            $table->decimal('selling_price_usd', 12, 2)->default(0)->after('cost_price_usd');
        });

        Schema::create('customers', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 160);
            $table->string('phone', 40)->nullable()->index();
            $table->string('email', 191)->nullable();
            $table->string('address', 500)->nullable();
            $table->timestamps();
            $table->index('name');
        });

        Schema::create('suppliers', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 160);
            $table->string('contact_person', 160)->nullable();
            $table->string('phone', 40)->nullable()->index();
            $table->string('email', 191)->nullable();
            $table->string('address', 500)->nullable();
            $table->timestamps();
            $table->index('name');
        });

        Schema::create('store_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('key', 100)->unique();
            $table->string('value', 255);
            $table->timestamps();
        });

        Schema::create('purchases', function (Blueprint $table): void {
            $table->id();
            $table->string('invoice_number', 80)->unique();
            $table->foreignId('supplier_id')->constrained()->restrictOnDelete();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->date('purchased_at');
            $table->decimal('total_usd', 12, 2);
            $table->string('notes', 500)->nullable();
            $table->timestamps();
            $table->index('purchased_at');
        });

        Schema::create('purchase_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('purchase_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('quantity');
            $table->decimal('unit_cost_usd', 12, 2);
            $table->decimal('line_total_usd', 12, 2);
            $table->timestamps();
        });

        Schema::create('sales', function (Blueprint $table): void {
            $table->id();
            $table->string('invoice_number', 80)->unique();
            $table->foreignId('cashier_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->dateTime('sold_at');
            $table->decimal('total_usd', 12, 2);
            $table->unsignedInteger('exchange_rate_khr_per_usd');
            $table->decimal('paid_usd', 12, 2)->default(0);
            $table->unsignedBigInteger('paid_khr')->default(0);
            $table->decimal('change_usd', 12, 2)->default(0);
            $table->timestamps();
            $table->index('sold_at');
            $table->index('customer_id');
        });

        Schema::create('sale_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('sale_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('quantity');
            $table->decimal('unit_price_usd', 12, 2);
            $table->decimal('line_total_usd', 12, 2);
            $table->timestamps();
        });

        Schema::table('stock_movements', function (Blueprint $table): void {
            $table->foreignId('purchase_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('sale_id')->nullable()->constrained()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('stock_movements', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('sale_id');
            $table->dropConstrainedForeignId('purchase_id');
        });

        Schema::dropIfExists('sale_items');
        Schema::dropIfExists('sales');
        Schema::dropIfExists('purchase_items');
        Schema::dropIfExists('purchases');
        Schema::dropIfExists('store_settings');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('customers');

        Schema::table('products', function (Blueprint $table): void {
            $table->dropColumn(['cost_price_usd', 'selling_price_usd']);
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn('is_active');
        });
    }
};
