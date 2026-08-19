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
        Schema::create('progress_inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('progress_claim_id')
                ->constrained('progress_claims')->restrictOnDelete();
            $table->foreignId('contract_term_id')
                ->constrained('contract_terms')->restrictOnDelete();
            $table->string('bapk_number')->unique();
            $table->date('inspection_date');
            $table->string('result'); // passed / failed
            $table->text('note')->nullable();
            $table->string('bapk_file')->nullable();
            $table->foreignId('inspected_by')
                ->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index('result');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('progress_inspections');
    }
};
