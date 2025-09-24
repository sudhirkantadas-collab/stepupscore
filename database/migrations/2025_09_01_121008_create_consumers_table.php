<?php

use App\Enums\ConsumerStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consumers', function (Blueprint $table) {
            $table->id();
            $table->string('email_id')->unique()->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('mobile_number')->unique();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();

            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->text('address')->nullable();
            $table->unsignedBigInteger('pin_code')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('gender')->nullable();
            $table->string('occupation', 50)->nullable();
            $table->string('nominee_name', 60)->nullable();
            $table->date('nominee_dob')->nullable();
            $table->string('nominee_relation')->nullable();
            $table->string('utm_source', 60)->nullable();
            $table->string('utm_medium', 255)->nullable();
            $table->string('utm_campaign', 60)->nullable();
            $table->unsignedBigInteger('referred_by')->nullable();
            $table->smallInteger('is_verified')->default(0);

            $table->tinyInteger('status')->default(ConsumerStatus::ACTIVE->value)->comment('1 => ACTIVE, 2 => SUSPENDED');

            $table->string('aadhaar_number')->nullable();
            $table->string('aadhaar_document')->nullable(); // file path / URL

            $table->string('pan_number')->nullable();
            $table->string('pan_document')->nullable(); // file path / URL

            $table->string('other_document_name')->nullable();
            $table->string('other_document_file')->nullable(); // file path / URL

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
        Schema::dropIfExists('consumers');
    }
};
