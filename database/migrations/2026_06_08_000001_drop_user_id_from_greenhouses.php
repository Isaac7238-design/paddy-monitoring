<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Consolidate greenhouse ownership to a single `owner_id` column.
     * The redundant `user_id` column is removed — all queries now use `owner_id`.
     */
    public function up(): void
    {
        Schema::table('greenhouses', function (Blueprint $table) {
            // Drop the foreign key constraint first, then the column
            if (Schema::hasColumn('greenhouses', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('greenhouses', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->onDelete('cascade');
        });

        // Restore user_id from owner_id
        \Illuminate\Support\Facades\DB::statement('UPDATE greenhouses SET user_id = owner_id');
    }
};
