<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('internship_programs', function (Blueprint $table) {
            $table->decimal('fee', 10, 2)->default(0)->after('avg_rating');
            $table->string('fee_label')->nullable()->after('fee'); // e.g. "Enrolment Fee"
        });
    }

    public function down(): void
    {
        Schema::table('internship_programs', function (Blueprint $table) {
            $table->dropColumn(['fee', 'fee_label']);
        });
    }
};
