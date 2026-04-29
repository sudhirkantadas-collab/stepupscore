<?php

use App\Enums\UserStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('first_name');
    $table->string('last_name');
    $table->string('email')->unique();
    $table->timestamp('email_verified_at')->nullable();
    $table->string('user_role');
    $table->string('employee_code');
    $table->string('department')->nullable();  // nullable
    $table->string('designation')->nullable(); // nullable
    $table->string('mobile_number');
    $table->date('date_of_birth')->nullable(); // nullable
    $table->string('gender')->nullable();      // nullable
    $table->string('aadhaar_number')->nullable(); // nullable
    $table->string('pan_number')->nullable();     // nullable
    $table->string('state')->nullable();       // nullable
    $table->string('city')->nullable();        // nullable
    $table->text('address')->nullable();       // nullable
    
    $table->string('password');
    $table->tinyInteger('status')->default(UserStatus::ACTIVE->value);
    $table->rememberToken();

    $table->timestamp('created_at')->useCurrent();
    $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
    $table->softDeletes();
    $table->unsignedBigInteger('created_by')->nullable();
    $table->unsignedBigInteger('updated_by')->nullable();
    $table->unsignedBigInteger('deleted_by')->nullable();
    
});

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
