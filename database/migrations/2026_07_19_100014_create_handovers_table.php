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
        Schema::create('handovers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contract_id')
                ->constrained('contracts')->restrictOnDelete();
            $table->foreignId('vendor_id')
                ->constrained('vendors')->restrictOnDelete();
            $table->string('bast_number')->unique();
            $table->date('handover_date');
            $table->text('note')->nullable();
            $table->string('bast_file')->nullable();
            $table->foreignId('approved_by')
                ->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('handovers');
    }
};
