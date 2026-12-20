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
        Schema::create('job_guarantee_courses', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->longText('description')->nullable();
            $table->json('features')->nullable();
            $table->integer('duration_days')->nullable()->comment('Duration in days');
            $table->decimal('salary_range_min', 10, 2)->nullable()->comment('Minimum salary range');
            $table->decimal('salary_range_max', 10, 2)->nullable()->comment('Maximum salary range');
            $table->decimal('fees', 10, 2)->nullable()->comment('Course fee (general)');
            $table->decimal('online_fees', 10, 2)->nullable()->comment('Online course fee');
            $table->decimal('offline_fees', 10, 2)->nullable()->comment('Offline course fee');
            $table->boolean('is_refundable')->default(true)->comment('Is course fee refundable?');
            $table->text('refund_condition')->nullable()->comment('Refund condition description');
            $table->text('target_audience')->nullable()->comment('Target audience description');
            $table->boolean('placement_guarantee')->default(true)->comment('100% placement guarantee');
            $table->string('feature_image')->nullable();
            $table->boolean('status')->default(true)->comment('Course status active/inactive');
            $table->integer('sort_order')->default(0)->comment('Sorting order');
            $table->string('meta_title')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->text('meta_description')->nullable();
            $table->softDeletes();
            $table->timestamps();
            
            // Indexes for better query performance
            $table->index('status');
            $table->index('sort_order');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_guarantee_courses');
    }
};
