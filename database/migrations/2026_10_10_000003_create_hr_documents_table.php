<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hr_documents', function (Blueprint $table) {
            $table->id();
            $table->string('type', 40);                                   // offer_letter | experience_letter | salary_structure
            $table->foreignId('hr_company_id')->constrained('hr_companies')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('reference_no')->nullable();
            $table->date('issue_date')->nullable();
            $table->string('employee_name');
            $table->json('data')->nullable();                             // all type-specific fields
            $table->timestamps();

            $table->index(['type', 'hr_company_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hr_documents');
    }
};
