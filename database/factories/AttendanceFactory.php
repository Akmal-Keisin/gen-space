<?php

namespace Database\Factories;

use App\Models\Attendance;
use App\Models\Schedule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Attendance>
 */
class AttendanceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'schedule_id' => Schedule::factory(),
            'schedule_snapshot' => [],
            'date' => $this->faker->date(),
        ];
    }
}
