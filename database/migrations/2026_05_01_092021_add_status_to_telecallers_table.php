<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('telecallers', function (Blueprint $table) {
            $table->enum('status', ['agree', 'disagree', 'follow_up'])
                  ->default('follow_up')
                  ->after('annual_income');
        });
    }

    public function down(): void
    {
        Schema::table('telecallers', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};