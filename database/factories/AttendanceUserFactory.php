<?php

namespace Database\Factories;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AttendanceUser>
 */
class AttendanceUserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'attendance_id' => Attendance::factory(),
            'user_id' => User::factory(),
            'status' => $this->faker->randomElement(['pending', 'early', 'on-time', 'late']),
            'attended_at' => $this->faker->dateTimeThisMonth(),
        ];
    }
}
