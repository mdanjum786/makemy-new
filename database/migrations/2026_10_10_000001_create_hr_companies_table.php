<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hr_companies', function (Blueprint $table) {
            $table->id();
            $table->string('name');                              // legal name used in letters
            $table->string('short_name')->nullable();            // e.g. "Provana" shown in annexure header
            $table->string('logo_path')->nullable();
            $table->string('signatory_name')->nullable();
            $table->string('signatory_designation')->nullable();
            $table->string('signature_path')->nullable();
            $table->string('stamp_path')->nullable();            // company seal
            $table->text('registered_address')->nullable();
            $table->text('office_address')->nullable();
            $table->string('city')->nullable();                  // default "Place" in letters
            $table->string('cin')->nullable();
            $table->string('gst')->nullable();
            $table->string('website')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('footer_note')->nullable();             // extra footer line (e.g. parent/group company)
            $table->string('brand_color', 20)->default('#1f3c88');
            $table->longText('default_terms')->nullable();       // employment agreement template (HTML)
            $table->boolean('is_default')->default(false);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hr_companies');
    }
};
