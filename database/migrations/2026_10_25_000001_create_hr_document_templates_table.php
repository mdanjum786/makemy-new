<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hr_document_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hr_company_id')->constrained('hr_companies')->cascadeOnDelete();
            $table->string('type', 40);                      // HrDocument::TYPES key
            $table->string('name');
            $table->longText('body');                        // HTML with {placeholders}
            $table->boolean('is_default')->default(false);   // preselected for new documents
            $table->timestamps();

            $table->index(['hr_company_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hr_document_templates');
    }
};
