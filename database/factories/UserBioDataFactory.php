<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserBioData>
 */
class UserBioDataFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'full_name' => $this->faker->name(),
            'phone_number' => $this->faker->numerify('08##########'),
            'nickname' => $this->faker->firstName(),
            'birth_city' => $this->faker->city(),
            'date_of_birth' => $this->faker->date('Y-m-d', '-15 years'),
            'gender' => $this->faker->randomElement(['male', 'female']),
            'talent' => $this->faker->sentence(),
            'interests' => $this->faker->sentence(),
            'father_name' => $this->faker->name('male'),
            'father_phone' => $this->faker->numerify('08##########'),
            'mother_name' => $this->faker->name('female'),
            'mother_phone' => $this->faker->numerify('08##########'),
        ];
    }
}
