<?php

namespace Database\Seeders;

use App\Enums\ApplicantStatus;
use Illuminate\Database\Seeder;
use App\Models\Applicant;

class ApplicantSeeder extends Seeder
{
    public function run(): void
    {
        Applicant::factory()->status(ApplicantStatus::INITIATED)->count(20)->create();
    }
}
