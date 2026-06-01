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
    Schema::table('users', function (Blueprint $table) {
        $table->tinyInteger('status')
              ->default(UserStatus::ACTIVE->value) // 1 = Active
              ->change();
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->tinyInteger('status')
              ->default(UserStatus::INACTIVE->value) // 0 = Inactive
              ->change();
    });
}
};