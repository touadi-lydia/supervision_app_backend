<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ResearchResearcher;
use App\Models\Researcher;
use App\Models\PreviousResearch;
use Faker\Factory as Faker;

class ResearchResearcherSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        $researchers = Researcher::pluck('researcher_id')->toArray();
        $previousResearches = PreviousResearch::pluck('id')->toArray();

        foreach ($previousResearches as $researchId) {
            $assigned = $faker->randomElements($researchers, rand(1, 3));
            foreach ($assigned as $researcherId) {
                ResearchResearcher::factory()->create([
                    'researcher_id' => $researcherId,
                    'research_id' => $researchId
                ]);
            }
        }
    }
}