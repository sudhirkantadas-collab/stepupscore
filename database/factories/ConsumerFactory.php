<?php

namespace Database\Factories;

use App\Models\Consumer;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Enums\Gender;
use App\Enums\ConsumerStatus;

class ConsumerFactory extends Factory
{
    protected $model = Consumer::class;

    public function definition()
    {
        return [
            'email_id' => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'mobile_number' => $this->faker->unique()->numerify('##########'),
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'city' => $this->faker->city(),
            'state' => $this->faker->city(),
            'address' => $this->faker->address(),
            'pin_code' => $this->faker->postcode(),
            'date_of_birth' => $this->faker->date('Y-m-d'),
            'gender' => $this->faker->randomElement(Gender::class),
            'occupation' => $this->faker->jobTitle(),
            'nominee_name' => $this->faker->name(),
            'nominee_dob' => $this->faker->date('Y-m-d'),
            'nominee_relation' => $this->faker->word(),
            'utm_source' => $this->faker->word(),
            'utm_medium' => $this->faker->word(),
            'utm_campaign' => $this->faker->word(),
            'referred_by' => $this->faker->userName(),
            'is_verified' => $this->faker->boolean(),
            'status' => $this->faker->randomElement(ConsumerStatus::class),
        ];
    }
}
