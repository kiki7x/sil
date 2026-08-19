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
        Schema::create('negotiations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('procurement_package_id')
                ->constrained('procurement_packages')->restrictOnDelete();
            $table->foreignId('vendor_offer_id')
                ->constrained('vendor_offers')->restrictOnDelete();
            $table->foreignId('vendor_id')
                ->constrained('vendors')->restrictOnDelete();
            $table->decimal('initial_amount', 15, 2);
            $table->decimal('negotiated_amount', 15, 2);
            $table->date('negotiation_date');
            $table->text('negotiation_note')->nullable();
            $table->string('negotiation_file')->nullable();
            $table->foreignId('negotiated_by')
                ->constrained('users')->restrictOnDelete();
            $table->string('status')->default('in_progress');
            $table->timestamps();

            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('negotiations');
    }
};
