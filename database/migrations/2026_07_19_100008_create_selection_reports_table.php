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
        Schema::create('selection_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('procurement_package_id')
                ->constrained('procurement_packages')->restrictOnDelete();
            $table->foreignId('negotiation_id')
                ->constrained('negotiations')->restrictOnDelete();
            $table->foreignId('vendor_id')
                ->constrained('vendors')->restrictOnDelete();
            $table->string('bahp_number')->unique();
            $table->date('bahp_date');
            $table->decimal('final_amount', 15, 2);
            $table->string('bahp_file')->nullable();
            $table->foreignId('issued_by')
                ->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('selection_reports');
    }
};
