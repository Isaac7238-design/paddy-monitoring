<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('greenhouse_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('diagnosis_id')->nullable()->constrained()->onDelete('cascade');
            $table->enum('type', ['environmental', 'disease', 'combined']);
            $table->enum('severity', ['info', 'warning', 'critical']);
            $table->string('title_en');
            $table->string('title_bm');
            $table->text('message_en');
            $table->text('message_bm');
            $table->text('recommendation_en');
            $table->text('recommendation_bm');
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            
            $table->index(['user_id', 'is_read']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alerts');
    }
};
