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
        Schema::table('consumers', function (Blueprint $table) {
            $table->after('other_document_file', function (Blueprint $table) {
                $table->string('cibil_document')->nullable();
                $table->integer('cibil_parse_status')->nullable();
                $table->json('cibil_parse_data')->nullable();
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('consumers', function (Blueprint $table) {
            $table->dropColumn(['cibil_document', 'cibil_parse_status', 'cibil_parse_data']);
        });
    }
};
