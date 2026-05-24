<?php

namespace Database\Factories;

use App\Models\Region;
use App\Models\Village;
use App\Models\Group;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Schedule>
 */
class ScheduleFactory extends Factory
{
    public function definition(): array
    {
        $manageableType = $this->faker->randomElement([Region::class, Village::class, Group::class]);
        $manageableId = $manageableType::withoutGlobalScopes()->inRandomOrder()->first()?->id ?? 1;

        $clockIn = $this->faker->time('H:i');
        $clockOut = date('H:i', strtotime($clockIn) + $this->faker->numberBetween(1, 4) * 3600);

        return [
            'name' => 'Schedule ' . $this->faker->words(3, true),
            'date' => $this->faker->dateTimeBetween('-1 month', '+1 month')->format('Y-m-d'),
            'clock_in' => $clockIn,
            'clock_out' => $clockOut,
            'user_categories' => $this->faker->randomElements(['pre-teenager', 'teenager', 'adult'], $this->faker->numberBetween(1, 3)),
            'manageable_id' => $manageableId,
            'manageable_type' => $manageableType,
        ];
    }
}
