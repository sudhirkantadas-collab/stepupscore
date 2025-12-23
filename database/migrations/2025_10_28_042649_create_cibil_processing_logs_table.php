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
        Schema::create('cibil_processing_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consumer_id')->constrained()->onDelete('cascade');
            $table->string('event_type'); // started, processing, completed, failed, retry
            $table->string('status')->nullable(); // current status
            $table->text('message')->nullable(); // log message
            $table->json('context')->nullable(); // additional context data
            $table->text('error_message')->nullable(); // error details if any
            $table->text('stack_trace')->nullable(); // error stack trace
            $table->integer('attempt_number')->default(1); // retry attempt number
            $table->timestamp('processed_at')->nullable(); // when the processing happened
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cibil_processing_logs');
    }
};
