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
        Schema::create('configs', function (Blueprint $table) {
            $table->id();
            $table->string('banner_image')->nullable();
            $table->string('logo')->nullable();
            $table->string('email')->nullable();
            $table->string('fav_icon')->nullable();
            $table->string('phone_no', 20)->nullable();
            $table->string('whatsapp_no',20)->nullable();
            $table->longText('about_us')->nullable();
            // $table->string('logo')->nullable();
            // $table->string('logo')->nullable();
            // $table->string('logo')->nullable();
            // $table->string('logo')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('configs');
    }
};
