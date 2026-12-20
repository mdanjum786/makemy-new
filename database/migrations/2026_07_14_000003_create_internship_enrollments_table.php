<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('internship_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('internship_program_id')->constrained('internship_programs')->onDelete('cascade');
            $table->foreignId('enquiry_id')->nullable()->constrained('enquiries')->onDelete('set null');

            // Payment details
            $table->decimal('fee_paid', 10, 2)->default(0);
            $table->string('razorpay_order_id')->nullable();
            $table->string('razorpay_payment_id')->nullable();
            $table->string('razorpay_signature')->nullable();
            $table->enum('payment_status', ['pending', 'paid', 'failed'])->default('pending');
            $table->timestamp('payment_at')->nullable();

            // Enrollment status
            $table->enum('status', ['enrolled', 'in_progress', 'completed', 'cancelled'])->default('enrolled');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->timestamp('completed_at')->nullable();

            // Admin notes
            $table->text('admin_notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['user_id', 'internship_program_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internship_enrollments');
    }
};
