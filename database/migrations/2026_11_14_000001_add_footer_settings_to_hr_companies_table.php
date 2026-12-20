<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hr_companies', function (Blueprint $table) {
            if (!Schema::hasColumn('hr_companies', 'footer_layout')) {
                $table->string('footer_layout', 20)->default('logo_left')->after('header_fields');
            }
            if (!Schema::hasColumn('hr_companies', 'footer_fields')) {
                $table->json('footer_fields')->nullable()->after('footer_layout');
            }
        });
    }

    public function down(): void
    {
        Schema::table('hr_companies', function (Blueprint $table) {
            if (Schema::hasColumn('hr_companies', 'footer_fields')) {
                $table->dropColumn('footer_fields');
            }
            if (Schema::hasColumn('hr_companies', 'footer_layout')) {
                $table->dropColumn('footer_layout');
            }
        });
    }
};
