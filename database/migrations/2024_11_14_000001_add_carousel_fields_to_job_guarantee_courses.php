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
        Schema::table('job_guarantee_courses', function (Blueprint $table) {
            // Add carousel and student placement fields
            $table->json('student_placements')->nullable()->after('meta_description')->comment('Student placements data for carousel');
            $table->json('company_logos')->nullable()->after('student_placements')->comment('Company logos for carousel');
            $table->json('placement_highlights')->nullable()->after('company_logos')->comment('Placement highlights/testimonials');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_guarantee_courses', function (Blueprint $table) {
            $table->dropColumn(['student_placements', 'company_logos', 'placement_highlights']);
        });
    }
};
