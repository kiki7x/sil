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
        Schema::create('procurement_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('procurement_proposal_id')
                ->constrained('procurement_proposals')->restrictOnDelete();
            $table->string('package_number')->unique();
            $table->string('name');
            $table->decimal('budget_ceiling', 15, 2);
            $table->string('mak_code');
            $table->decimal('hps_amount', 15, 2);
            $table->string('hps_file')->nullable();
            $table->string('procurement_method'); // direct_appointment / mini_competition
            $table->string('status')->default('draft');
            $table->foreignId('published_by')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index('procurement_method');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('procurement_packages');
    }
};
