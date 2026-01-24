<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\WorkExperience>
 */
class WorkExperienceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'employee_applicant_id' => fake()->numberBetween(1, 10),
            'company_name' => fake()->company(),
            'position' => fake()->jobTitle(),
            'job_description' => fake()->sentence(6),
            'start_date' => fake()->dateTimeBetween('-10 years', '-2 years')?->format('Y-m-d'),
            'end_date' => fake()->optional()->dateTimeBetween('-2 years', 'now')?->format('Y-m-d'),
            'is_current' => fake()->boolean(30),
            'location' => fake()->city(),
        ];
    }
}
