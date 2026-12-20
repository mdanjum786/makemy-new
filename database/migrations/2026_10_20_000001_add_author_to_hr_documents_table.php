<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hr_documents', function (Blueprint $table) {
            if (!Schema::hasColumn('hr_documents', 'author')) {
                $table->string('author')->nullable()->after('employee_name'); // PDF / Word "Author" property
            }
        });
    }

    public function down(): void
    {
        Schema::table('hr_documents', function (Blueprint $table) {
            if (Schema::hasColumn('hr_documents', 'author')) $table->dropColumn('author');
        });
    }
};
