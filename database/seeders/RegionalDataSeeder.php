<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\Region;
use App\Models\Village;
use Illuminate\Database\Seeder;

class RegionalDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $regions = [
            [
                'name' => 'West Java',
                'villages' => [
                    [
                        'name' => 'Bandung City',
                        'groups' => ['Group 1', 'Group 2'],
                    ],
                    [
                        'name' => 'Bogor',
                        'groups' => ['Group 3'],
                    ],
                ],
            ],
            [
                'name' => 'Central Java',
                'villages' => [
                    [
                        'name' => 'Semarang',
                        'groups' => ['Group 4'],
                    ],
                ],
            ],
            [
                'name' => 'East Java',
                'villages' => [
                    [
                        'name' => 'Surabaya',
                        'groups' => ['Group 5', 'Group 6'],
                    ],
                ],
            ],
        ];

        foreach ($regions as $regionData) {
            $region = Region::create(['name' => $regionData['name']]);

            foreach ($regionData['villages'] as $villageData) {
                $village = Village::create([
                    'region_id' => $region->id,
                    'name' => $villageData['name'],
                ]);

                foreach ($villageData['groups'] as $groupName) {
                    Group::create([
                        'village_id' => $village->id,
                        'name' => $groupName,
                    ]);
                }
            }
        }
    }
}
