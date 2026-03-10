<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SubMenu>
 */
class SubMenuFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'menu_id' => fake()->name(),
            'name' => fake()->name(),
            'url' => fake()->name(),
            'order' => fake()->name(),
            'is_active' => fake()->name(),
        ];
    }
}
