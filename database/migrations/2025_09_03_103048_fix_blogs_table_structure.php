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
        Schema::table('blogs', function (Blueprint $table) {
            // Change category_id from string to integer
            $table->integer('category_id')->nullable()->change();
            
            // Make feature_image nullable
            $table->string('feature_image')->nullable()->change();
            
            // Change feature from string to boolean
            $table->boolean('feature')->default(0)->change();
            
            // Change status from integer to boolean
            $table->boolean('status')->default(0)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->string('category_id')->change();
            $table->string('feature_image')->change();
            $table->string('feature')->change();
            $table->integer('status')->change();
        });
    }
};
