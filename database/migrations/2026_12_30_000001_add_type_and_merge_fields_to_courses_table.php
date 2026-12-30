<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Makes `courses` the one table for every type of course (normal, job guarantee, internship).
 *
 * This only prepares the columns. Run `php artisan courses:merge` afterwards to copy the rows from
 * job_guarantee_courses and internship_programs. No data is deleted here.
 */
return new class extends Migration
{
    private array $columns = [
        'type', 'legacy_id', 'sort_order', 'subtitle', 'features',
        'duration_days', 'salary_range_min', 'salary_range_max', 'online_fees', 'offline_fees',
        'is_refundable', 'refund_condition', 'target_audience', 'placement_guarantee',
        'student_placements', 'company_logos', 'placement_highlights',
        'benefits', 'faqs', 'internship_types', 'interns_trained', 'placement_rate',
        'partner_companies', 'avg_rating', 'fee_label',
    ];

    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->string('type', 30)->default('course')->after('id');
            $table->unsignedBigInteger('legacy_id')->nullable()->after('type')
                ->comment('Id in the old job_guarantee_courses or internship_programs table');
            $table->integer('sort_order')->default(0)->after('status');

            // Shared
            $table->string('subtitle')->nullable();
            $table->json('features')->nullable();

            // Job guarantee courses
            $table->string('duration_days', 20)->nullable();
            $table->decimal('salary_range_min', 10, 2)->nullable();
            $table->decimal('salary_range_max', 10, 2)->nullable();
            $table->decimal('online_fees', 10, 2)->nullable();
            $table->decimal('offline_fees', 10, 2)->nullable();
            $table->boolean('is_refundable')->default(false);
            $table->text('refund_condition')->nullable();
            $table->text('target_audience')->nullable();
            $table->boolean('placement_guarantee')->default(false);
            $table->json('student_placements')->nullable();
            $table->json('company_logos')->nullable();
            $table->json('placement_highlights')->nullable();

            // Internships
            $table->json('benefits')->nullable();
            $table->json('faqs')->nullable();
            $table->json('internship_types')->nullable();
            $table->string('interns_trained')->nullable();
            $table->string('placement_rate')->nullable();
            $table->string('partner_companies')->nullable();
            $table->string('avg_rating')->nullable();
            $table->string('fee_label')->nullable();

            $table->index(['type', 'status', 'sort_order']);
            $table->unique(['type', 'legacy_id']);
        });

        // Job guarantee courses and internships may have no picture, no text, and a longer meta description
        Schema::table('courses', function (Blueprint $table) {
            $table->string('feature_image')->nullable()->change();
            $table->longText('description')->nullable()->change();
            $table->text('meta_description')->nullable()->change();
        });

        foreach (['internship_enrollments', 'internship_certificates'] as $name) {
            Schema::table($name, function (Blueprint $table) use ($name) {
                $table->unsignedBigInteger('course_id')->nullable()->after('user_id');
                $table->unsignedBigInteger('internship_program_id')->nullable()->change();
                $name === 'internship_enrollments'
                    ? $table->unique(['user_id', 'course_id'])
                    : $table->index('course_id');
            });
        }
    }

    public function down(): void
    {
        // After "courses:merge --drop-old" the courses table holds the only copy of these rows
        if (!Schema::hasTable('job_guarantee_courses') || !Schema::hasTable('internship_programs')) {
            throw new RuntimeException('Cannot undo: the old course tables were deleted. Restore a database backup instead.');
        }

        foreach (['internship_enrollments', 'internship_certificates'] as $name) {
            Schema::table($name, function (Blueprint $table) use ($name) {
                $name === 'internship_enrollments'
                    ? $table->dropUnique(['user_id', 'course_id'])
                    : $table->dropIndex(['course_id']);
                $table->dropColumn('course_id');
            });
        }

        Schema::table('courses', function (Blueprint $table) {
            $table->dropUnique(['type', 'legacy_id']);
            $table->dropIndex(['type', 'status', 'sort_order']);
        });
        // Rows copied by courses:merge would otherwise turn into normal courses
        DB::table('courses')->where('type', '!=', 'course')->whereNotNull('legacy_id')->delete();
        Schema::table('courses', fn (Blueprint $table) => $table->dropColumn($this->columns));
    }
};
