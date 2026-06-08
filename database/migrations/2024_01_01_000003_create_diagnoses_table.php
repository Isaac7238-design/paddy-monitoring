<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diagnoses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('greenhouse_id')->nullable()->constrained()->onDelete('set null');
            $table->string('image_path');
            $table->string('predicted_disease');
            $table->float('confidence');
            $table->json('all_probabilities');
            $table->text('description_en');
            $table->text('description_bm');
            $table->text('treatment_en');
            $table->text('treatment_bm');
            $table->enum('severity', ['low', 'medium', 'high', 'critical']);
            $table->json('environmental_recommendations');
            $table->timestamp('diagnosed_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diagnoses');
    }
};
