<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('environmental_readings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('greenhouse_id')->constrained()->onDelete('cascade');
            $table->float('temperature'); // Celsius
            $table->float('humidity'); // Percentage
            $table->float('soil_moisture'); // Percentage
            $table->float('light_intensity')->nullable(); // Lux
            $table->float('ph_level')->nullable();
            $table->enum('risk_level', ['low', 'medium', 'high', 'critical'])->default('low');
            $table->text('risk_description')->nullable();
            $table->timestamp('recorded_at');
            $table->timestamps();
            
            // Index for faster queries
            $table->index(['greenhouse_id', 'recorded_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('environmental_readings');
    }
};
