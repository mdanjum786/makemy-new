<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificate_companies', function (Blueprint $table) {
            $table->id();
            $table->string('name');                         // company display name
            $table->string('logo_path')->nullable();        // logo image filename
            $table->string('signatory_name');               // person who signs
            $table->string('signatory_designation')->nullable();
            $table->string('signature_path')->nullable();   // signature image filename
            $table->boolean('is_default')->default(false);  // pre-select this one
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificate_companies');
    }
};
