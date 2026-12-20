<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $columns = [
        'employee_code', 'phone', 'father_name', 'address',
        'designation', 'department', 'date_of_joining', 'date_of_relieving',
    ];

    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'employee_code'))     $table->string('employee_code')->nullable();
            if (!Schema::hasColumn('users', 'phone'))             $table->string('phone', 20)->nullable();
            if (!Schema::hasColumn('users', 'father_name'))       $table->string('father_name')->nullable();
            if (!Schema::hasColumn('users', 'address'))           $table->text('address')->nullable();
            if (!Schema::hasColumn('users', 'designation'))       $table->string('designation')->nullable();
            if (!Schema::hasColumn('users', 'department'))        $table->string('department')->nullable();
            if (!Schema::hasColumn('users', 'date_of_joining'))   $table->date('date_of_joining')->nullable();
            if (!Schema::hasColumn('users', 'date_of_relieving')) $table->date('date_of_relieving')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            foreach ($this->columns as $col) {
                if (Schema::hasColumn('users', $col)) $table->dropColumn($col);
            }
        });
    }
};
