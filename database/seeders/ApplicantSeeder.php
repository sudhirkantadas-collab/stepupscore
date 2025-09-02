<?php

namespace Database\Seeders;

use App\Enums\ApplicantStatus;
use App\Models\Applicant;
use Illuminate\Database\Seeder;

class ApplicantSeeder extends Seeder
{
    public function run(): void
    {
        Applicant::factory()->status(ApplicantStatus::INITIATED)->count(20)->create();
    }
}
