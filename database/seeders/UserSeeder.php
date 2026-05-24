<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\User;
use App\Models\UserBioData;
use App\Models\UserEducationCollege;
use App\Models\UserEducationElementary;
use App\Models\UserEducationJuniorHigh;
use App\Models\UserEducationSeniorHigh;
use App\Models\UserForeignerData;
use App\Models\UserJobData;
use App\Models\UserMarriageData;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $groups = Group::withoutGlobalScopes()->pluck('id');

        if ($groups->isEmpty()) {
            $this->command->warn('No groups found. Please run RegionalDataSeeder first.');

            return;
        }

        User::factory()
            ->count(500)
            ->make()
            ->each(function (User $user) use ($groups) {
                $user->group_id = $groups->random();
                $user->save();

                UserBioData::factory()->create(['user_id' => $user->id]);
                UserForeignerData::factory()->create(['user_id' => $user->id]);
                UserEducationElementary::factory()->create(['user_id' => $user->id]);
                UserEducationJuniorHigh::factory()->create(['user_id' => $user->id]);
                UserEducationSeniorHigh::factory()->create(['user_id' => $user->id]);
                UserEducationCollege::factory()->create(['user_id' => $user->id]);
                UserJobData::factory()->create(['user_id' => $user->id]);
                UserMarriageData::factory()->create(['user_id' => $user->id]);
            });
    }
}
