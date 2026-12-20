<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            // Add user_id field if it doesn't exist
            if (!Schema::hasColumn('enquiries', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('id');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            }
            
            // Add status field if it doesn't exist
            if (!Schema::hasColumn('enquiries', 'status')) {
                $table->enum('status', ['pending', 'contacted', 'resolved', 'rejected'])->default('pending')->after('msg');
            }
            
            // Rename contact_no to contact_no if it exists as phone
            if (Schema::hasColumn('enquiries', 'phone') && !Schema::hasColumn('enquiries', 'contact_no')) {
                $table->renameColumn('phone', 'contact_no');
            }
            
            // Rename message to msg if it exists as message
            if (Schema::hasColumn('enquiries', 'message') && !Schema::hasColumn('enquiries', 'msg')) {
                $table->renameColumn('message', 'msg');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            // Drop foreign key constraint
            if (Schema::hasColumn('enquiries', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
            
            // Drop status column
            if (Schema::hasColumn('enquiries', 'status')) {
                $table->dropColumn('status');
            }
            
            // Revert column renames
            if (Schema::hasColumn('enquiries', 'contact_no')) {
                $table->renameColumn('contact_no', 'phone');
            }
            
            if (Schema::hasColumn('enquiries', 'msg')) {
                $table->renameColumn('msg', 'message');
            }
        });
    }
};
