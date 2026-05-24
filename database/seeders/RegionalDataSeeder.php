<?php

namespace Database\Seeders;

use App\Models\Region;
use App\Models\Village;
use App\Models\Group;
use Illuminate\Database\Seeder;

class RegionalDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Region::factory()
            ->count(5)
            ->has(
                Village::factory()
                    ->count(10)
                    ->has(
                        Group::factory()
                            ->count(5)
                    )
            )
            ->create();
    }
}
