<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PreviousResearch;

class PreviousResearchesSeeder extends Seeder
{
    public function run(): void
    {
        PreviousResearch::factory()->count(50)->create();
    }
}