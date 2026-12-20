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
        Schema::table('courses', function (Blueprint $table) {
            // Add category_id column if it doesn't exist
            if (!Schema::hasColumn('courses', 'category_id')) {
                $table->unsignedBigInteger('category_id')->nullable()->after('name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // Remove category_id column
            if (Schema::hasColumn('courses', 'category_id')) {
                $table->dropColumn('category_id');
            }
        });
    }
};
