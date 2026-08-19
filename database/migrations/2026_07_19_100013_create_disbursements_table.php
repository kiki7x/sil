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
        Schema::create('disbursements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('progress_inspection_id')
                ->constrained('progress_inspections')->restrictOnDelete();
            $table->foreignId('contract_term_id')
                ->constrained('contract_terms')->restrictOnDelete();
            $table->foreignId('contract_id')
                ->constrained('contracts')->restrictOnDelete();
            $table->string('sp2d_number')->unique();
            $table->decimal('amount', 15, 2);
            $table->date('disbursement_date');
            $table->boolean('spj_verified')->default(false);
            $table->foreignId('spj_verified_by')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->timestamp('spj_verified_at')->nullable();
            $table->string('sp2d_file')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();

            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disbursements');
    }
};
