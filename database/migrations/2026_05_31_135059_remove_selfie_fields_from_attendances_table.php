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
        try {
            Schema::table('attendances', function (Blueprint $table) {
                $table->dropColumn(['selfie_in', 'selfie_out']);
            });
        } catch (Throwable $e) {
            // Ignore if column doesn't exist or already dropped
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        try {
            Schema::table('attendances', function (Blueprint $table) {
                $table->string('selfie_in')->nullable()->after('device');
                $table->string('selfie_out')->nullable()->after('selfie_in');
            });
        } catch (Throwable $e) {
            // Ignore if column already exists
        }
    }
};
