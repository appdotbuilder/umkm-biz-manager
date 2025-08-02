<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique()->comment('Unique invoice number');
            $table->foreignId('customer_id')->nullable()->constrained();
            $table->foreignId('user_id')->constrained();
            $table->date('sale_date')->comment('Date of sale');
            $table->decimal('subtotal', 12, 2)->comment('Subtotal amount');
            $table->decimal('tax_amount', 12, 2)->default(0)->comment('Tax amount');
            $table->decimal('total_amount', 12, 2)->comment('Total amount');
            $table->enum('payment_method', ['cash', 'bank_transfer', 'credit_card', 'debit_card', 'credit'])->comment('Payment method');
            $table->enum('status', ['pending', 'completed', 'cancelled'])->default('pending')->comment('Sale status');
            $table->text('notes')->nullable()->comment('Additional notes');
            $table->timestamps();
            
            $table->index('sale_date');
            $table->index('status');
            $table->index(['customer_id', 'sale_date']);
            $table->index(['user_id', 'sale_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};