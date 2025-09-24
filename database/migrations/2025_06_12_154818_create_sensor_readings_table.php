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
        Schema::create('sensor_readings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('device_id')->nullable();
            $table->float('temperature')->nullable(); //DHT11
            $table->float('humidity')->nullable(); //DHT11
            $table->float('pm2_5')->nullable();      // Fine particles
            $table->float('co')->nullable();        // MQ-7
            $table->float('methane')->nullable(); //MQ-4
            $table->float('multiple_gas')->nullable(); //MQ-135
            $table->float('sound')->nullable(); // ky-38
            $table->timestamp('recorded_at')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sensor_readings');
    }
};
