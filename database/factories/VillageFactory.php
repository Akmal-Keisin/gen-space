<?php

namespace Database\Factories;

use App\Models\Region;
use App\Models\Village;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Village>
 */
class VillageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'region_id' => Region::factory(),
            'name' => 'Village '.$this->faker->city().' '.$this->faker->numberBetween(1, 1000),
        ];
    }
}
