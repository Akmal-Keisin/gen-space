<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserEducationSeniorHigh>
 */
class UserEducationSeniorHighFactory extends Factory
{
    public function definition(): array
    {
        $isSmk = $this->faker->boolean();
        return [
            'user_id' => User::factory(),
            'name' => ($isSmk ? 'SMKN ' : 'SMAN ') . $this->faker->numberBetween(1, 10) . ' ' . $this->faker->city(),
            'address' => $this->faker->address(),
            'is_smk' => $isSmk,
            'smk_major' => $isSmk ? $this->faker->randomElement(['Computer Science', 'Accounting', 'Engineering']) : null,
            'year_entered' => $this->faker->numberBetween(2009, 2024),
            'status' => $this->faker->randomElement(['enrolled', 'graduated', 'dropped']),
        ];
    }
}
