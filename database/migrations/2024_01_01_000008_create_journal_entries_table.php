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
        Schema::create('journal_entries', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number')->unique()->comment('Journal entry reference number');
            $table->date('entry_date')->comment('Date of journal entry');
            $table->text('description')->comment('Description of the transaction');
            $table->foreignId('user_id')->constrained();
            $table->string('source_type')->nullable()->comment('Source model type (Sale, Purchase, etc.)');
            $table->unsignedBigInteger('source_id')->nullable()->comment('Source model ID');
            $table->timestamps();
            
            $table->index('entry_date');
            $table->index(['source_type', 'source_id']);
            $table->index('reference_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('journal_entries');
    }
};