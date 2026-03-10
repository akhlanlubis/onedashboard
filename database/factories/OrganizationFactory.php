<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Organization>
 */
class OrganizationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        $isCurrent = fake()->boolean(30);
        $startDate = fake()->dateTimeBetween('-10 years', '-2 years');
        $endDate = $isCurrent ? null : fake()->dateTimeBetween($startDate, 'now');

        return [
            'employee_applicant_id' => fake()->numberBetween(1, 10),
            'organization_name' => fake()->company(), 
            'role' => fake()->jobTitle(), 
            'description' => fake()->sentence(10), 
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate?->format('Y-m-d'), 
            'is_current' => $isCurrent,
            'location' => fake()->city(),
        ];
    }
}
