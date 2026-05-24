<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\UserEducationCollege;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserEducationCollege>
 */
class UserEducationCollegeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => 'Universitas '.$this->faker->city(),
            'faculty' => $this->faker->word().' Faculty',
            'study_program' => $this->faker->jobTitle(),
            'year_entered' => $this->faker->numberBetween(2012, 2024),
            'semester' => $this->faker->numberBetween(1, 8),
            'status' => $this->faker->randomElement(['enrolled', 'leave', 'graduated', 'dropped']),
        ];
    }
}
