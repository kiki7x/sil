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
        Schema::create('vendor_invitations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('procurement_package_id')
                ->constrained('procurement_packages')->cascadeOnDelete();
            $table->foreignId('vendor_id')
                ->constrained('vendors')->restrictOnDelete();
            $table->string('invitation_number');
            $table->date('invitation_date');
            $table->string('invitation_file')->nullable();
            $table->string('response_status')->default('pending');
            $table->timestamp('responded_at')->nullable();
            $table->foreignId('invited_by')
                ->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index('response_status');
            $table->unique(['procurement_package_id', 'vendor_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendor_invitations');
    }
};
