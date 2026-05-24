<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\UserForeignerData;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserForeignerData>
 */
class UserForeignerDataFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'province' => $this->faker->state(),
            'regency' => $this->faker->city(),
            'region' => 'Foreign Region '.$this->faker->word(),
            'village' => 'Foreign Village '.$this->faker->word(),
            'group' => 'Foreign Group '.$this->faker->word(),
        ];
    }
}
