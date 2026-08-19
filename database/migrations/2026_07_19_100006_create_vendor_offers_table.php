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
        Schema::create('vendor_offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_invitation_id')
                ->constrained('vendor_invitations')->cascadeOnDelete();
            $table->foreignId('vendor_id')
                ->constrained('vendors')->restrictOnDelete();
            $table->foreignId('procurement_package_id')
                ->constrained('procurement_packages')->restrictOnDelete();
            $table->decimal('offer_amount', 15, 2);
            $table->string('offer_file')->nullable();
            $table->json('supporting_documents')->nullable();
            $table->timestamp('submitted_at')->nullable();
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
        Schema::dropIfExists('vendor_offers');
    }
};
