<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ResearchSupervision;
use App\Models\Researcher;
use Faker\Factory as Faker;

class ResearchSupervisionsSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        $researchers = Researcher::pluck('researcher_id')->toArray();

        ResearchSupervision::factory()->count(20)->make()->each(function ($supervision) use ($researchers, $faker) {
            $supervision->researcher1_id = $faker->randomElement($researchers);
            $supervision->supervisor1_id = $faker->randomElement($researchers);
            $supervision->supervisor2_id = $faker->optional()->randomElement($researchers);
            $supervision->save();
        });
    }
}