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
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->string('company_name');
            $table->string('director_name');
            $table->text('address');
            $table->string('phone');
            $table->string('email');
            $table->string('npwp')->unique();
            $table->string('nib')->unique();
            $table->string('ktp_file')->nullable();
            $table->string('deed_file')->nullable();
            $table->string('nib_file')->nullable();
            $table->string('npwp_file')->nullable();
            $table->string('tax_report_file')->nullable();
            $table->string('verification_status')->default('pending');
            $table->foreignId('verified_by')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('rejection_note')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('verification_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};
