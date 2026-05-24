<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserMarriageData>
 */
class UserMarriageDataFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'status' => $this->faker->randomElement(['ready_to_marry', 'not_ready', 'open_to_guidance']),
            'candidate_criteria' => $this->faker->paragraph(),
            'target_marriage_age' => $this->faker->numberBetween(20, 35),
        ];
    }
}
