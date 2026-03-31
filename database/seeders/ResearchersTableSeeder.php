<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Researcher;

class ResearchersTableSeeder extends Seeder
{
    public function run(): void
    {
        Researcher::factory()->count(30)->create();
    }
}