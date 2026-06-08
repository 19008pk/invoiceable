<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::connection('tenant')->create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('display_name')->index();
            $table->string('email')->nullable()->index();
            $table->string('phone')->nullable()->index();
            $table->string('tax_identifier')->nullable()->index();
            $table->text('billing_address')->nullable();
            $table->text('shipping_address')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedInteger('credit_terms_days')->default(0);
            $table->unsignedBigInteger('version')->default(1);
            $table->foreignId('created_by')->nullable()->index();
            $table->foreignId('updated_by')->nullable()->index();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::connection('tenant')->create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name')->index();
            $table->string('type')->default('service')->index();
            $table->string('sku')->nullable()->index();
            $table->text('description')->nullable();
            $table->string('unit')->nullable();
            $table->decimal('unit_price', 14, 4);
            $table->string('tax_category')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('version')->default(1);
            $table->foreignId('created_by')->nullable()->index();
            $table->foreignId('updated_by')->nullable()->index();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::connection('tenant')->create('invoices', function (Blueprint $table) {
            $table->id();
            $table->uuid('client_uuid')->nullable()->unique();
            $table->foreignId('customer_id')->index();
            $table->string('invoice_number')->nullable();
            $table->string('numbering_series')->default('default');
            $table->string('status')->default('draft')->index();
            $table->date('invoice_date')->index();
            $table->date('due_date')->nullable()->index();
            $table->decimal('subtotal', 14, 4)->default(0);
            $table->decimal('discount_total', 14, 4)->default(0);
            $table->decimal('tax_total', 14, 4)->default(0);
            $table->decimal('total', 14, 4)->default(0);
            $table->decimal('amount_paid', 14, 4)->default(0);
            $table->text('notes')->nullable();
            $table->text('terms')->nullable();
            $table->unsignedBigInteger('version')->default(1);
            $table->foreignId('created_by')->nullable()->index();
            $table->foreignId('updated_by')->nullable()->index();
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['numbering_series', 'invoice_number']);
            $table->index(['customer_id', 'status']);
            $table->index(['due_date', 'status']);
        });

        Schema::connection('tenant')->create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->index();
            $table->foreignId('product_id')->nullable()->index();
            $table->string('description');
            $table->decimal('quantity', 14, 4);
            $table->decimal('unit_price', 14, 4);
            $table->decimal('discount_amount', 14, 4)->default(0);
            $table->decimal('tax_rate', 8, 4)->default(0);
            $table->decimal('tax_amount', 14, 4)->default(0);
            $table->decimal('line_total', 14, 4);
            $table->timestamps();
        });

        Schema::connection('tenant')->create('payments', function (Blueprint $table) {
            $table->id();
            $table->uuid('idempotency_key')->unique();
            $table->foreignId('invoice_id')->index();
            $table->foreignId('customer_id')->index();
            $table->decimal('amount', 14, 4);
            $table->string('method')->index();
            $table->date('payment_date')->index();
            $table->string('reference_number')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('voided_at')->nullable();
            $table->foreignId('voided_by')->nullable();
            $table->unsignedBigInteger('version')->default(1);
            $table->foreignId('created_by')->nullable()->index();
            $table->foreignId('updated_by')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('payments');
        Schema::connection('tenant')->dropIfExists('invoice_items');
        Schema::connection('tenant')->dropIfExists('invoices');
        Schema::connection('tenant')->dropIfExists('products');
        Schema::connection('tenant')->dropIfExists('customers');
    }
};
