<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('weather_statuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_id')->constrained()->onDelete('cascade');

            // Status fields as enum-backed integers
            $table->unsignedTinyInteger('temperature_status')->nullable();
            $table->unsignedTinyInteger('humidity_status')->nullable();
            $table->unsignedTinyInteger('pm2_5_status')->nullable();
            $table->unsignedTinyInteger('co_status')->nullable();
            $table->unsignedTinyInteger('methane_status')->nullable();
            $table->unsignedTinyInteger('sound_status')->nullable();
            $table->unsignedTinyInteger('multiple_gas_avg')->nullable();

            // Average values
            $table->float('temperature_avg')->nullable();
            $table->float('humidity_avg')->nullable();
            $table->float('pm2_5_avg')->nullable();
            $table->float('co_avg')->nullable();
            $table->float('methane_avg')->nullable();
            $table->float('sound_avg')->nullable();
            $table->float('multiple_gas_status')->nullable();

            $table->unsignedTinyInteger('overall_status')->nullable();
            $table->json('reference_data')->nullable();

            // Timestamp of this evaluation
            $table->timestamp('recorded_at')->nullable();


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('weather_statuses');
    }
};
