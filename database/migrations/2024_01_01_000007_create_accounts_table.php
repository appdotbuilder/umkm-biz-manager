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
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->comment('Account code');
            $table->string('name')->comment('Account name');
            $table->enum('type', ['asset', 'liability', 'equity', 'income', 'expense'])->comment('Account type');
            $table->text('description')->nullable()->comment('Account description');
            $table->boolean('is_active')->default(true)->comment('Is account active');
            $table->timestamps();
            
            $table->index('type');
            $table->index('is_active');
            $table->index(['type', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};