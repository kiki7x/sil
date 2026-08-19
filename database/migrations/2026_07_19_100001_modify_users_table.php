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
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->string('nip')->nullable()->unique()->after('phone');
            $table->string('position')->nullable()->after('nip');
            $table->foreignId('work_unit_id')->nullable()->after('position')
                ->constrained('work_units')->nullOnDelete();
            $table->string('avatar')->nullable()->after('work_unit_id');
            $table->boolean('is_active')->default(true)->after('avatar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('work_unit_id');
            $table->dropColumn([
                'phone',
                'nip',
                'position',
                'avatar',
                'is_active',
            ]);
        });
    }
};
