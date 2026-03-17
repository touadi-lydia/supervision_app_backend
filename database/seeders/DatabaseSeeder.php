<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks
        Schema::disableForeignKeyConstraints();
        
        // Clear tables using DB facade
        DB::table('research_researcher')->truncate();
        DB::table('research_supervisions')->truncate();
        DB::table('project_supervisions')->truncate();
        DB::table('previous_researches')->truncate();
        DB::table('researchers')->truncate();
        DB::table('students')->truncate();
        DB::table('users')->truncate();
        
        // Enable foreign key checks
        Schema::enableForeignKeyConstraints();
        
        // Add data using factories
        \App\Models\User::factory(10)->create();
        \App\Models\Student::factory(20)->create();
        \App\Models\Researcher::factory(15)->create();
        \App\Models\PreviousResearch::factory(8)->create();
        \App\Models\ProjectSupervision::factory(10)->create();
        \App\Models\ResearchSupervision::factory(10)->create();
        
        // Now update the supervisor IDs after researchers exist
        $researcherIds = DB::table('researchers')->pluck('researcher_id')->toArray();
        
        if (!empty($researcherIds)) {
            // Update project supervisions with random supervisors
            $projectIds = DB::table('project_supervisions')->pluck('id')->toArray();
            foreach ($projectIds as $projectId) {
                DB::table('project_supervisions')
                    ->where('id', $projectId)
                    ->update([
                        'supervisor1_id' => $researcherIds[array_rand($researcherIds)]
                    ]);
            }
            
            // Create pivot relationships for research supervisions
            $researchIds = DB::table('research_supervisions')->pluck('id')->toArray();
            
            foreach ($researchIds as $researchId) {
                $numResearchers = rand(1, min(3, count($researcherIds)));
                $selectedKeys = array_rand($researcherIds, $numResearchers);
                $selectedResearchers = is_array($selectedKeys) 
                    ? array_intersect_key($researcherIds, array_flip($selectedKeys)) 
                    : [$researcherIds[$selectedKeys]];
                
                $isFirst = true;
                foreach ($selectedResearchers as $researcherId) {
                    DB::table('research_researcher')->insert([
                        'research_supervision_id' => $researchId,
                        'researcher_id' => $researcherId,
                        'role' => $isFirst ? 'team_leader' : 'member',
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                    $isFirst = false;
                }
            }
        }
        
        $this->command->info(' All tables seeded successfully with factories and relationships!');
    }
}