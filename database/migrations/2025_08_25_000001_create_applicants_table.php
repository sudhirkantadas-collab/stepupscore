<?php

use App\Enums\ApplicantStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applicants', function (Blueprint $table) {
            $table->id();
            $table->string('applicant_code')->unique();
            $table->string('applicant_name');
            $table->string('position');
            $table->date('apply_date');
            $table->string('branch_name');
            $table->string('city');
            $table->string('state');
            $table->string('department')->nullable();
            $table->string('job_role')->nullable();
            $table->string('job_type')->nullable();
            $table->string('location');
            $table->string('experience')->nullable();
            $table->string('email_id');
            $table->string('mobile_number');
            $table->text('address');
            $table->date('date_of_joining')->nullable();
            $table->decimal('salary', 12, 2)->nullable();
            $table->string('status')->default(ApplicantStatus::INITIATED);
            $table->date('date_of_birth')->nullable();
            $table->string('gender')->nullable();
            $table->string('aadhaar_number')->nullable();
            $table->string('pan_number')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->softDeletes();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applicants');
    }
};