<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_settings', function (Blueprint $table) {
            $table->id();
            $table->string('page_key')->unique();        // e.g. internship_list, internship_detail, course_list, blog_list
            $table->string('page_label');                // Human-readable name
            $table->string('banner_image')->nullable();  // Banner / hero background image
            $table->string('banner_title')->nullable();  // Optional heading override
            $table->string('banner_subtitle')->nullable(); // Optional subtitle override
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_settings');
    }
};
