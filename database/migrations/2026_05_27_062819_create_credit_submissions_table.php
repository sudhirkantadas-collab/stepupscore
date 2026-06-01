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
        Schema::create('credit_submissions', function (Blueprint $table) {
            $table->id();
           // Change these from required to nullable
$table->string('name')->nullable();          // was ->string('name')
$table->string('pan_number')->nullable();    // was ->string('pan_number', 10)
$table->string('mobile', 10)->nullable();    // was ->string('mobile', 10)
$table->string('email')->nullable();         // was ->string('email')
$table->text('address')->nullable();         // was ->text('address')
            $table->date('date_of_birth')->nullable();
 
            // Top Proposer section
            $table->enum('proposer_type', ['phone', 'email', 'nr'])->nullable();
            $table->string('proposer_value')->nullable(); // stores phone/email value
 
            // Bottom Proposer section (for file upload path)
            $table->enum('report_proposer_type', ['phone', 'email', 'nr'])->nullable();
            $table->string('report_proposer_value')->nullable();
 
            // CIBIL Report PDF
            $table->string('report_path')->nullable();
 
            $table->boolean('consent')->default(false);
            $table->enum('status', ['pending', 'in_review', 'completed', 'rejected'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('credit_submissions');
    }
};
