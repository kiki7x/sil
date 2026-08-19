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
        Schema::create('progress_claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contract_term_id')
                ->constrained('contract_terms')->restrictOnDelete();
            $table->foreignId('contract_id')
                ->constrained('contracts')->restrictOnDelete();
            $table->foreignId('vendor_id')
                ->constrained('vendors')->restrictOnDelete();
            $table->date('claim_date');
            $table->decimal('progress_percentage', 5, 2);
            $table->text('description')->nullable();
            $table->json('evidence_files')->nullable();
            $table->string('invoice_file')->nullable();
            $table->string('tax_invoice_file')->nullable();
            $table->string('status')->default('submitted');
            $table->timestamps();

            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('progress_claims');
    }
};
