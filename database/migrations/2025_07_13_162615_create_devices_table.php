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
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();           // Unique device code or ID
            $table->string('location_name');            // Human-readable name (e.g., "Kandy FCT Roof")
            $table->string('ip_address')->nullable();   // Last known IP address (optional)
            $table->decimal('lat', 10, 7)->nullable();   // Latitude
            $table->decimal('lng', 10, 7)->nullable();   // Longitude
            $table->unsignedTinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};
