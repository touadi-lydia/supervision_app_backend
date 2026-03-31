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

        
            $supervisor1 = $faker->randomElement($researchers);

            $remaining = array_diff($researchers, [$supervisor1]);
            $supervisor2 = $faker->optional()->randomElement($remaining);

            $remainingForResearcher = array_diff($researchers, [$supervisor1]);
            $researcher1 = $faker->randomElement($remainingForResearcher);

            $supervision->researcher1_id = $researcher1;
            $supervision->supervisor1_id = $supervisor1;
            $supervision->supervisor2_id = $supervisor2;

            $supervision->save();
        });
    }
}