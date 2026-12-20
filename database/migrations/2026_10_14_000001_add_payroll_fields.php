<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $userColumns = ['pan_no', 'uan_no', 'esic_no', 'bank_name', 'bank_account_no', 'ifsc_code'];

    public function up(): void
    {
        Schema::table('hr_companies', function (Blueprint $table) {
            if (!Schema::hasColumn('hr_companies', 'payroll_settings')) {
                $table->json('payroll_settings')->nullable(); // salary split, PF/ESIC/PT rules, days basis
            }
        });

        Schema::table('users', function (Blueprint $table) {
            foreach ($this->userColumns as $col) {
                if (!Schema::hasColumn('users', $col)) $table->string($col, 60)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('hr_companies', function (Blueprint $table) {
            if (Schema::hasColumn('hr_companies', 'payroll_settings')) $table->dropColumn('payroll_settings');
        });

        Schema::table('users', function (Blueprint $table) {
            foreach ($this->userColumns as $col) {
                if (Schema::hasColumn('users', $col)) $table->dropColumn($col);
            }
        });
    }
};
