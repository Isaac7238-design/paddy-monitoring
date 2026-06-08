<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add missing columns to greenhouses table
        Schema::table('greenhouses', function (Blueprint $table) {
            if (!Schema::hasColumn('greenhouses', 'owner_id')) {
                $table->unsignedBigInteger('owner_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('greenhouses', 'paddy_variety')) {
                $table->string('paddy_variety')->nullable()->after('location');
            }
            if (!Schema::hasColumn('greenhouses', 'planting_date')) {
                $table->date('planting_date')->nullable()->after('paddy_variety');
            }
            if (!Schema::hasColumn('greenhouses', 'cultivation_stage')) {
                $table->string('cultivation_stage')->nullable()->after('planting_date');
            }
            if (!Schema::hasColumn('greenhouses', 'notes')) {
                $table->text('notes')->nullable()->after('cultivation_stage');
            }
        });

        // Copy user_id into owner_id for existing rows
        DB::statement('UPDATE greenhouses SET owner_id = user_id WHERE owner_id IS NULL');

        // Add missing columns to users table
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'language')) {
                $table->string('language')->default('en')->after('email');
            }
        });
    }

    public function down(): void
    {
        Schema::table('greenhouses', function (Blueprint $table) {
            $table->dropColumn(['owner_id', 'paddy_variety', 'planting_date', 'cultivation_stage', 'notes']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('language');
        });
    }
};
