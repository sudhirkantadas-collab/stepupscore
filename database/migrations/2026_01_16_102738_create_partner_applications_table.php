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
        Schema::create('partner_applications', function (Blueprint $table) {
            $table->id();
            $table->string('profile_type'); // personal / company

            // Personal
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('mobile');
            $table->string('email');
            $table->string('pan')->nullable();
            $table->string('aadhaar')->nullable();
            $table->date('dob')->nullable();
            $table->string('gender')->nullable();

            // Company
            $table->string('company_name')->nullable();
            $table->string('authorized_person')->nullable();

            // Files
            $table->string('pan_file')->nullable();
            $table->string('aadhaar_file')->nullable();
            $table->string('photo')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partner_applications');
    }
};
