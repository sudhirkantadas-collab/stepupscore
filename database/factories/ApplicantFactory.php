<?php

namespace Database\Factories;

use App\Enums\ApplicantStatus;
use App\Models\Applicant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Applicant>
 */
class ApplicantFactory extends Factory
{
    protected $model = Applicant::class;

    public function definition(): array
    {
        return [
            'applicant_code' => $this->faker->unique()->bothify('APP-####'),
            'applicant_name' => $this->faker->name(),
            'position' => $this->faker->jobTitle(),
            'apply_date' => $this->faker->date(),
            'branch_name' => $this->faker->company(),
            'city' => $this->faker->city(),
            'state' => $this->faker->city(),
            'location' => $this->faker->address(),
            'experience' => $this->faker->numberBetween(0, 30),
            'email_id' => $this->faker->unique()->safeEmail(),
            'mobile_number' => $this->faker->phoneNumber(),
            'address' => $this->faker->address(),
            'date_of_joining' => $this->faker->optional()->date(),
            'salary' => $this->faker->optional()->randomNumber(6),
            'status' => $this->faker->randomElement(ApplicantStatus::class),
        ];
    }

    public function status(ApplicantStatus $status): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => $status,
        ]);
    }
}
