<?php

namespace Database\Seeders;

use App\Enums\Saas\UserPermission;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'first_name' => 'System',
            'last_name' => 'Admin',
            'email' => 'admin@swissgold.app',
            'password' => 'password',
            'user_role' => UserRole::ADMIN,
        ]);
    }
}
