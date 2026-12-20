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
            // Add missing fields
            if (!Schema::hasColumn('courses', 'slug')) {
                $table->string('slug')->nullable()->after('name');
            }
            if (!Schema::hasColumn('courses', 'offer_price')) {
                $table->float('offer_price', 10, 2)->nullable()->after('price');
            }
            if (!Schema::hasColumn('courses', 'lessions')) {
                $table->string('lessions')->nullable()->after('offer_price');
            }
            if (!Schema::hasColumn('courses', 'enroll_students')) {
                $table->string('enroll_students')->nullable()->after('lessions');
            }
            
            // Fix typo in trending field if it exists as 'tranding'
            if (Schema::hasColumn('courses', 'tranding')) {
                $table->renameColumn('tranding', 'trending');
            } elseif (!Schema::hasColumn('courses', 'trending')) {
                $table->string('trending')->default(0)->after('feature');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // Remove added fields
            if (Schema::hasColumn('courses', 'slug')) {
                $table->dropColumn('slug');
            }
            if (Schema::hasColumn('courses', 'offer_price')) {
                $table->dropColumn('offer_price');
            }
            if (Schema::hasColumn('courses', 'lessions')) {
                $table->dropColumn('lessions');
            }
            if (Schema::hasColumn('courses', 'enroll_students')) {
                $table->dropColumn('enroll_students');
            }
            
            // Revert trending field changes
            if (Schema::hasColumn('courses', 'trending')) {
                $table->renameColumn('trending', 'tranding');
            }
        });
    }
};
