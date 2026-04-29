<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('employee_code')->unique();
            $table->foreignId('applicant_id')->nullable()->constrained('applicants')->nullOnDelete();
            $table->string('employee_name');
            $table->string('position');
            $table->string('department')->nullable();
            $table->string('job_role')->nullable();
            $table->string('job_type')->nullable();
            $table->string('branch_name');
            $table->string('city');
            $table->string('state');
            $table->string('location');
            $table->string('experience')->nullable();
            $table->string('email_id');
            $table->string('mobile_number');
            $table->text('address');
            $table->date('date_of_joining')->nullable();
            $table->decimal('salary', 12, 2)->nullable();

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
        Schema::dropIfExists('employees');
    }
};