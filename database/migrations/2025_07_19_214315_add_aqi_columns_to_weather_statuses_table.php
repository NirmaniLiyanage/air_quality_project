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
        Schema::table('weather_statuses', function (Blueprint $table) {
            $table->unsignedInteger('pm2_5_aqi')->nullable()->after('pm2_5_avg');
            $table->unsignedInteger('co_aqi')->nullable()->after('co_avg');
            $table->unsignedInteger('overall_aqi')->nullable()->after('sound_avg');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('weather_statuses', function (Blueprint $table) {
            $table->dropColumn(['pm2_5_aqi', 'co_aqi', 'overall_aqi']);
        });
    }
};
