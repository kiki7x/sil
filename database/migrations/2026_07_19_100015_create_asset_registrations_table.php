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
        Schema::create('asset_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('handover_id')
                ->constrained('handovers')->restrictOnDelete();
            $table->foreignId('contract_id')
                ->constrained('contracts')->restrictOnDelete();
            $table->string('item_name');
            $table->string('nup_number');
            $table->integer('quantity');
            $table->string('unit');
            $table->decimal('acquisition_value', 15, 2);
            $table->date('acquisition_date');
            $table->string('condition')->default('good'); // good / fair / poor
            $table->string('location')->nullable();
            $table->foreignId('registered_by')
                ->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index('nup_number');
            $table->index('condition');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_registrations');
    }
};
