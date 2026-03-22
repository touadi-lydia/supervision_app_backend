<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Student;
use App\Models\Researcher;
use App\Models\PreviousResearch;
use App\Models\ProjectSupervision;
use App\Models\ResearchSupervision;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Starting database seeding...');
        
        // ==========================================
        // STEP 1: Disable foreign key checks
        // ==========================================
        Schema::disableForeignKeyConstraints();
        $this->command->info('✓ Foreign key checks disabled');
        
        // ==========================================
        // STEP 2: Clear all tables (reset data)
        // ==========================================
        $this->command->info('Clearing existing data...');
        
        DB::table('research_researcher')->truncate();
        $this->command->info('  ✓ research_researcher table cleared');
        
        ResearchSupervision::truncate();
        $this->command->info('  ✓ research_supervisions table cleared');
        
        ProjectSupervision::truncate();
        $this->command->info('  ✓ project_supervisions table cleared');
        
        PreviousResearch::truncate();
        $this->command->info('  ✓ previous_researches table cleared');
        
        Researcher::truncate();
        $this->command->info('  ✓ researchers table cleared');
        
        Student::truncate();
        $this->command->info('  ✓ students table cleared');
        
        User::truncate();
        $this->command->info('  ✓ users table cleared');
        
        // ==========================================
        // STEP 3: Enable foreign key checks
        // ==========================================
        Schema::enableForeignKeyConstraints();
        $this->command->info('✓ Foreign key checks re-enabled');
        
        // ==========================================
        // STEP 4: Create data using factories
        // ==========================================
        $this->command->info('');
        $this->command->info('Creating test data with factories...');
        
        // Create 10 users with various roles
        $this->command->info('  Creating users...');
        User::factory(15)->create();
        
        // Create 20 students
        $this->command->info('  Creating students...');
        Student::factory(20)->create();
        
        // Create 15 researchers
         $userIds = DB::table('users')->pluck('id')->toArray();
        foreach ($userIds as $userId) {
            Researcher::factory()->create([
                'user_id' => $userId,
            ]);
        }
        
        // Create 8 previous researches
        $this->command->info('  Creating previous researches...');
        PreviousResearch::factory(8)->create();
        
        // Create 10 project supervisions
        $this->command->info('  Creating project supervisions...');
        ProjectSupervision::factory(10)->create();
        
        // Create 10 research supervisions
        $this->command->info('  Creating research supervisions...');
        ResearchSupervision::factory(10)->create();


        // ==========================================
        // STEP 5: Update project supervisions with real researcher IDs
        // ==========================================
        $this->command->info('');
        $this->command->info('🔗 Establishing relationships...');
        
        $researcherIds = DB::table('researchers')->pluck('researcher_id')->toArray();
        $studentsIds = DB::table('students')->pluck('student_id')->toArray();
        
        if (!empty($researcherIds)&&!empty($studentsIds)) {
            // Update project supervisions with random supervisors
            $projectIds = DB::table('project_supervisions')->pluck('id')->toArray();
            $updatedCount = 0;
            
            foreach ($projectIds as $projectId) {
                 $student1 = $studentsIds[array_rand($studentsIds)];
                 $student2 = null;
                if (rand(0, 1) === 1 && count($studentsIds) > 1) {
                    // Pick a different researcher for student2 2
                    do {
                        $student2 = $studentsIds[array_rand($studentsIds)];
                    } while ($student2 === $student1);
                } 

                 $supervisor1 = $researcherIds[array_rand($researcherIds)];
                 $supervisor2 = null;
                if (rand(0, 1) === 1 && count($researcherIds) > 1) {
                    // Pick a different researcher for supervisor 2
                    do {
                        $supervisor2 = $researcherIds[array_rand($researcherIds)];
                    } while ($supervisor2 === $supervisor1);
                } 
                
                DB::table('project_supervisions')
                    ->where('id', $projectId)
                    ->update([
                        'supervisor1_id' => $supervisor1,
                        'supervisor2_id' => $supervisor2,
                        'student1_id' => $student1,
                        'student2_id' => $student2,
                    ]);
                $updatedCount++;
            }
            $this->command->info("  ✓ Updated {$updatedCount} project supervisions with supervisors");
        }
        
        // ==========================================
        // STEP 6: Create pivot table relationships (research_researcher)
        // ==========================================
        $researchIds = DB::table('research_supervisions')->pluck('id')->toArray();
        
        if (!empty($researchIds) && !empty($researcherIds)) {
            $pivotCount = 0;
            $teamLeaderCount = 0;
            $memberCount = 0;
            
            foreach ($researchIds as $researchId) {
                // Random number of researchers per research (1-3)
                $numResearchers = rand(1, min(3, count($researcherIds)));
                
                // Randomly select unique researchers
                $selectedKeys = array_rand($researcherIds, $numResearchers);
                $selectedResearchers = is_array($selectedKeys) 
                    ? array_intersect_key($researcherIds, array_flip($selectedKeys)) 
                    : [$researcherIds[$selectedKeys]];
                
                $isFirst = true;
                foreach ($selectedResearchers as $researcherId) {
                    $role = $isFirst ? 'team_leader' : 'member';
                    
                    DB::table('research_researcher')->insert([
                        'research_supervision_id' => $researchId,
                        'researcher_id' => $researcherId,
                        'role' => $role,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                    
                    $pivotCount++;
                    if ($role === 'team_leader') {
                        $teamLeaderCount++;
                    } else {
                        $memberCount++;
                    }
                    $isFirst = false;
                }
            }
            
            $this->command->info("  ✓ Created {$pivotCount} research-researcher relationships");
            $this->command->info("    - Team Leaders: {$teamLeaderCount}");
            $this->command->info("    - Members: {$memberCount}");
        }
        
        // ==========================================
        // STEP 7: Create specific test users for authentication
        // ==========================================
        $this->command->info('');
        $this->command->info('Creating specific test users...');
        
        // Create admin user
        DB::table('users')->insert([
            'first_name' => 'Admin',
            'last_name' => 'System',
            'phone' => '+213 551 000001',
            'username' => 'admin.system',
            'email' => 'admin@esi.dz',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
            'is_active' => true,
            'email_verified_at' => now(),
            'reinitialized_password' => false,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        $this->command->info('  ✓ Admin user created (admin@esi.dz / admin123)');
        
        // Create labo_director user
        DB::table('users')->insert([
            'first_name' => 'Labo',
            'last_name' => 'Director',
            'phone' => '+213 551 000002',
            'username' => 'labo.director',
            'email' => 'director@esi.dz',
            'password' => bcrypt('director123'),
            'role' => 'labo_director',
            'is_active' => true,
            'email_verified_at' => now(),
            'reinitialized_password' => false,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        $this->command->info('  ✓ Labo Director user created (director@esi.dz / director123)');
        
        // Create labo_assistant user
        DB::table('users')->insert([
            'first_name' => 'Labo',
            'last_name' => 'Assistant',
            'phone' => '+213 551 000003',
            'username' => 'labo.assistant',
            'email' => 'assistant@esi.dz',
            'password' => bcrypt('assistant123'),
            'role' => 'labo_assistant',
            'is_active' => true,
            'email_verified_at' => now(),
            'reinitialized_password' => false,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        $this->command->info('  ✓ Labo Assistant user created (assistant@esi.dz / assistant123)');
        
        // Create supervisor user
        DB::table('users')->insert([
            'first_name' => 'Super',
            'last_name' => 'Visor',
            'phone' => '+213 551 000004',
            'username' => 'super.visor',
            'email' => 'supervisor@esi.dz',
            'password' => bcrypt('supervisor123'),
            'role' => 'supervisor',
            'is_active' => true,
            'email_verified_at' => now(),
            'reinitialized_password' => false,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        $this->command->info('  ✓ Supervisor user created (supervisor@esi.dz / supervisor123)');
        
        // Create regular researcher user
        DB::table('users')->insert([
            'first_name' => 'Regular',
            'last_name' => 'Researcher',
            'phone' => '+213 551 000005',
            'username' => 'regular.researcher',
            'email' => 'researcher@esi.dz',
            'password' => bcrypt('researcher123'),
            'role' => 'labo_assistant',
            'is_active' => true,
            'email_verified_at' => now(),
            'reinitialized_password' => false,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        $this->command->info('  ✓ Regular researcher user created (researcher@esi.dz / researcher123)');
        
        // ==========================================
        // STEP 8: Link researchers to users (optional)
        // ==========================================
        $this->command->info('');
        $this->command->info('🔗 Linking researchers to users...');
        
        // Get all users and researchers
        $users = DB::table('users')->get();
        $researchers = DB::table('researchers')->get();
        
        $linkedCount = 0;
        foreach ($researchers as $researcher) {
            // Try to find matching user by email
            $matchingUser = $users->first(function ($user) use ($researcher) {
                return $user->email === $researcher->email;
            });
            
            if ($matchingUser) {
                DB::table('researchers')
                    ->where('researcher_id', $researcher->researcher_id)
                    ->update(['user_id' => $matchingUser->id]);
                $linkedCount++;
            }
        }
        
        $this->command->info("  ✓ Linked {$linkedCount} researchers to their user accounts");
        
        // ==========================================
        // STEP 9: Final summary
        // ==========================================
        $this->command->info('');
        $this->command->info('╔══════════════════════════════════════════════════════════════╗');
        $this->command->info('║     DATABASE SEEDING COMPLETED SUCCESSFULLY!              ║');
        $this->command->info('╚══════════════════════════════════════════════════════════════╝');
        $this->command->info('');
        $this->command->info('Final Statistics:');
        $this->command->info('  • Users: 15 (10 factory + 5 specific)'.DB::table('users')->count());
        $this->command->info('  • Students: 20');
        $this->command->info('  • Researchers: '.DB::table('researchers')->count());
        $this->command->info('  • Previous Researches: 8');
        $this->command->info('  • Project Supervisions: 10');
        $this->command->info('  • Research Supervisions: 10');
        $this->command->info('  • Research-Researcher Relationships: ' . DB::table('research_researcher')->count());
        $this->command->info('');
        $this->command->info(' Test Users Credentials:');
        $this->command->info('  • Admin: admin@esi.dz / admin123');
        $this->command->info('  • Labo Director: director@esi.dz / director123');
        $this->command->info('  • Labo Assistant: assistant@esi.dz / assistant123');
        $this->command->info('  • Supervisor: supervisor@esi.dz / supervisor123');
        $this->command->info('  • Researcher: researcher@esi.dz / researcher123');
        $this->command->info('');
        $this->command->info(' All tables seeded successfully!');
    }
}