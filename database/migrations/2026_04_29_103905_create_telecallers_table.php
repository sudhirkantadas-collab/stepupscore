<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('telecallers', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
            $table->string('mobile_number', 15);
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->integer('current_civil_score')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->string('occupation')->nullable();
            $table->decimal('annual_income', 15, 2)->nullable();
            $table->string('employee_code')->nullable(); // logged-in user's employee code
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('telecallers');
    }
};