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
        Schema::create('partners', function (Blueprint $table) {
            $table->id();
            $table->string('partner_code')->unique();
            $table->string('partner_name');
            $table->string('refer_id')->nullable()->comment('Executive/Refer ID');
            $table->string('position');
            $table->string('department');
            $table->string('job_role');
            $table->string('job_type');
            $table->date('apply_date');
            $table->date('date_of_birth')->nullable();
            $table->string('gender')->nullable();
            $table->string('aadhaar_number')->nullable();
            $table->string('pan_number')->nullable();
            $table->string('branch_name');
            $table->string('city');
            $table->string('state');
            $table->string('location');
            $table->string('experience')->nullable();
            $table->string('email_id');
            $table->string('mobile_number');
            $table->string('address');
            $table->string('status')->default('initiated');
            $table->date('date_of_joining')->nullable();
            $table->decimal('salary', 12, 2)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partners');
    }
};