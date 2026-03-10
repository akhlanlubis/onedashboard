<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Company>
 */
class CompanyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_company' => fake()->name(),
            'status' => fake()->boolean(),
            'logo' => fake()->imageUrl(640, 480, 'company', true),
            'alamat' => fake()->address(),
            'keterangan' => fake()->sentence()
        ];
    }
}
