<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hr_companies', function (Blueprint $table) {
            if (!Schema::hasColumn('hr_companies', 'letterhead_layout')) {
                $table->string('letterhead_layout', 20)->default('classic')->after('brand_color'); // see HrCompany::LAYOUTS
            }
        });
    }

    public function down(): void
    {
        Schema::table('hr_companies', function (Blueprint $table) {
            if (Schema::hasColumn('hr_companies', 'letterhead_layout')) $table->dropColumn('letterhead_layout');
        });
    }
};
