<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserJobData>
 */
class UserJobDataFactory extends Factory
{
    public function definition(): array
    {
        $status = $this->faker->randomElement(['working', 'open_to_work', 'not_working']);
        $isWorking = $status === 'working';

        return [
            'user_id' => User::factory(),
            'employment_status' => $status,
            'employment_type' => $isWorking ? $this->faker->randomElement(['full_time', 'freelance', 'part_time', 'contract', 'volunteer', 'internship']) : null,
            'job_title' => $isWorking ? $this->faker->jobTitle() : null,
            'address' => $isWorking ? $this->faker->address() : null,
        ];
    }
}
