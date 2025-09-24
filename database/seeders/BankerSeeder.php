<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class BankerSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'first_name' => 'Banker',
            'last_name'  => 'Officer',
            'email'      => 'banker@stepupscore.app',
            'password'   => 'password',
            'user_role'  => UserRole::BANKER,
        ]);
    }
}
