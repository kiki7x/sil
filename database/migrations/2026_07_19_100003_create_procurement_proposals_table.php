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
        Schema::create('procurement_proposals', function (Blueprint $table) {
            $table->id();
            $table->string('proposal_number')->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('work_unit_id')
                ->constrained('work_units')->restrictOnDelete();
            $table->foreignId('proposed_by')
                ->constrained('users')->restrictOnDelete();
            $table->decimal('estimated_budget', 15, 2);
            $table->string('nota_dinas_file')->nullable();
            $table->string('status')->default('draft');
            // Telaah Aset (Kasubbag ADUM)
            $table->text('asset_review_note')->nullable();
            $table->foreignId('asset_reviewed_by')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->timestamp('asset_reviewed_at')->nullable();
            // Persetujuan KPA
            $table->text('kpa_approval_note')->nullable();
            $table->string('kpa_approval_file')->nullable();
            $table->foreignId('kpa_approved_by')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->timestamp('kpa_approved_at')->nullable();
            // Disposisi PPK
            $table->text('ppk_disposition_note')->nullable();
            $table->string('ppk_disposition_file')->nullable();
            $table->foreignId('ppk_reviewed_by')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->timestamp('ppk_reviewed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('procurement_proposals');
    }
};
