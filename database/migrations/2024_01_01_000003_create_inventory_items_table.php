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
        Schema::create('inventory_items', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Name of the inventory item');
            $table->string('sku')->unique()->comment('Stock Keeping Unit');
            $table->enum('type', ['raw_material', 'finished_product'])->comment('Type of inventory item');
            $table->text('description')->nullable()->comment('Item description');
            $table->integer('quantity')->default(0)->comment('Current stock quantity');
            $table->decimal('purchase_price', 12, 2)->comment('Purchase price per unit');
            $table->decimal('selling_price', 12, 2)->nullable()->comment('Selling price per unit');
            $table->integer('min_reorder_quantity')->default(0)->comment('Minimum quantity before reorder');
            $table->string('unit')->default('pcs')->comment('Unit of measurement');
            $table->timestamps();
            
            $table->index(['type', 'name']);
            $table->index('quantity');
            $table->index('min_reorder_quantity');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_items');
    }
};