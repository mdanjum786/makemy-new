<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hr_companies', function (Blueprint $table) {
            if (!Schema::hasColumn('hr_companies', 'header_fields')) {
                $table->json('header_fields')->nullable()->after('letterhead_layout');
            }
        });
    }

    public function down(): void
    {
        Schema::table('hr_companies', function (Blueprint $table) {
            if (Schema::hasColumn('hr_companies', 'header_fields')) {
                $table->dropColumn('header_fields');
            }
        });
    }
};
