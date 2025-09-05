<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Consumer;

class ConsumerSeeder extends Seeder
{
    public function run(): void
    {
        Consumer::factory()->count(20)->create();
    }
}
