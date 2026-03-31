<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UsersTableSeeder::class,
            StudentsTableSeeder::class,
            ResearchersTableSeeder::class,
            PreviousResearchesSeeder::class,
            ResearchResearcherSeeder::class,
            ResearchSupervisionsSeeder::class,
            ProjectSupervisionsSeeder::class,
        ]);
    }
}