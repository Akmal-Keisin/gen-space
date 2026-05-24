<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserEducationJuniorHigh>
 */
class UserEducationJuniorHighFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => 'SMPN ' . $this->faker->numberBetween(1, 10) . ' ' . $this->faker->city(),
            'address' => $this->faker->address(),
            'year_entered' => $this->faker->numberBetween(2006, 2021),
        ];
    }
}
