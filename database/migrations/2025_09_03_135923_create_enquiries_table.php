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
        // Check if table exists, if not create it, if it does, modify it
        if (!Schema::hasTable('enquiries')) {
            Schema::create('enquiries', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('name');
                $table->string('email');
                $table->string('contact_no')->nullable();
                $table->string('phone')->nullable();
                $table->string('subject')->nullable();
                $table->text('msg')->nullable();
                $table->text('message')->nullable();
                $table->enum('enquiry_type', ['course', 'technical', 'general'])->nullable();
                $table->enum('priority', ['low', 'medium', 'high'])->default('medium');
                $table->string('course_interest')->nullable();
                $table->string('contact_time')->nullable();
                $table->string('issue_type')->nullable();
                $table->string('device_info')->nullable();
                $table->boolean('follow_up')->default(true);
                $table->enum('status', ['pending', 'responded', 'closed'])->default('pending');
                $table->text('admin_response')->nullable();
                $table->timestamp('response_date')->nullable();
                $table->timestamps();
                
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
                $table->index(['status', 'priority']);
                $table->index('enquiry_type');
            });
        } else {
            // Table exists, add missing columns
            Schema::table('enquiries', function (Blueprint $table) {
                if (!Schema::hasColumn('enquiries', 'user_id')) {
                    $table->unsignedBigInteger('user_id')->nullable()->after('id');
                }
                if (!Schema::hasColumn('enquiries', 'phone')) {
                    $table->string('phone')->nullable()->after('email');
                }
                if (!Schema::hasColumn('enquiries', 'subject')) {
                    $table->string('subject')->nullable()->after('phone');
                }
                if (!Schema::hasColumn('enquiries', 'message')) {
                    $table->text('message')->nullable()->after('subject');
                }
                if (!Schema::hasColumn('enquiries', 'enquiry_type')) {
                    $table->enum('enquiry_type', ['course', 'technical', 'general'])->nullable()->after('message');
                }
                if (!Schema::hasColumn('enquiries', 'priority')) {
                    $table->enum('priority', ['low', 'medium', 'high'])->default('medium')->after('enquiry_type');
                }
                if (!Schema::hasColumn('enquiries', 'course_interest')) {
                    $table->string('course_interest')->nullable()->after('priority');
                }
                if (!Schema::hasColumn('enquiries', 'contact_time')) {
                    $table->string('contact_time')->nullable()->after('course_interest');
                }
                if (!Schema::hasColumn('enquiries', 'issue_type')) {
                    $table->string('issue_type')->nullable()->after('contact_time');
                }
                if (!Schema::hasColumn('enquiries', 'device_info')) {
                    $table->string('device_info')->nullable()->after('issue_type');
                }
                if (!Schema::hasColumn('enquiries', 'follow_up')) {
                    $table->boolean('follow_up')->default(true)->after('device_info');
                }
                if (!Schema::hasColumn('enquiries', 'status')) {
                    $table->enum('status', ['pending', 'responded', 'closed'])->default('pending')->after('follow_up');
                }
                if (!Schema::hasColumn('enquiries', 'admin_response')) {
                    $table->text('admin_response')->nullable()->after('status');
                }
                if (!Schema::hasColumn('enquiries', 'response_date')) {
                    $table->timestamp('response_date')->nullable()->after('admin_response');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enquiries');
    }
};
