<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('internship_programs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('banner_image')->nullable();
            $table->string('subtitle')->nullable();
            $table->text('description')->nullable();
            $table->json('features')->nullable();         // card items shown on page
            $table->json('benefits')->nullable();         // benefit list items
            $table->json('faqs')->nullable();             // Q&A pairs
            $table->json('internship_types')->nullable(); // dropdown options in enquiry form
            $table->string('interns_trained')->nullable()->default('500+');
            $table->string('placement_rate')->nullable()->default('95%');
            $table->string('partner_companies')->nullable()->default('50+');
            $table->string('avg_rating')->nullable()->default('4.8');
            $table->string('meta_title')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('meta_description', 500)->nullable();
            $table->boolean('status')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internship_programs');
    }
};
