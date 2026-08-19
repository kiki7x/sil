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
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('procurement_package_id')
                ->constrained('procurement_packages')->restrictOnDelete();
            $table->foreignId('selection_report_id')
                ->constrained('selection_reports')->restrictOnDelete();
            $table->foreignId('vendor_id')
                ->constrained('vendors')->restrictOnDelete();
            $table->string('contract_number')->unique();
            $table->string('contract_type'); // spk / contract
            $table->date('contract_date');
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('contract_amount', 15, 2);
            $table->string('contract_file')->nullable();
            $table->integer('term_count');
            $table->string('status')->default('active');
            $table->foreignId('signed_by')
                ->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index('contract_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
