<?php

namespace Database\Factories;

use App\Models\Village;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Group>
 */
class GroupFactory extends Factory
{
    public function definition(): array
    {
        return [
            'village_id' => Village::factory(),
            'name' => 'Group ' . $this->faker->streetName() . ' ' . $this->faker->numberBetween(1, 1000),
        ];
    }
}
