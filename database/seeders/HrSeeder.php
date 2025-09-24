<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class HrSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'first_name' => 'HR',
            'last_name' => 'Manager',
            'email' => 'hr@stepupscore.app',
            'password' => 'password',
            'user_role' => UserRole::HR,
        ]);
    }
}
