<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('internship_certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained('internship_enrollments')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('internship_program_id')->constrained('internship_programs')->onDelete('cascade');

            $table->string('certificate_number')->unique(); // e.g. CERT-2026-00001
            $table->string('issued_by_company')->nullable();   // company name on certificate
            $table->string('issued_by_name')->nullable();      // signatory name
            $table->string('issued_by_designation')->nullable();
            $table->string('logo_path')->nullable();           // company logo image
            $table->string('signature_path')->nullable();      // signatory signature image

            $table->date('issue_date');
            $table->boolean('is_published')->default(false);   // admin toggles to make visible to user
            $table->string('certificate_file')->nullable();    // generated PDF filename

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internship_certificates');
    }
};
