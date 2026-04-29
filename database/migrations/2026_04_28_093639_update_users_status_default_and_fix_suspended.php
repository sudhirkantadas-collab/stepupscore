<?php

use App\Enums\UserStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Fix any existing SUSPENDED records (old value 0 → new value 2)
        DB::table('users')->where('status', 0)->update(['status' => 2]);

        Schema::table('users', function (Blueprint $table) {
            $table->tinyInteger('status')
                  ->default(UserStatus::INACTIVE->value) // 0 = Inactive
                  ->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->tinyInteger('status')
                  ->default(UserStatus::ACTIVE->value)
                  ->change();
        });
    }
};