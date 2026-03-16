<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks
        Schema::disableForeignKeyConstraints();
        
        // Clear existing data
        DB::table('research_researcher')->truncate();
        DB::table('research_supervisions')->truncate();
        DB::table('project_supervisions')->truncate();
        DB::table('previous_researches')->truncate();
        DB::table('researchers')->truncate();
        DB::table('students')->truncate();
        DB::table('users')->truncate();
        
        // Insert users
        DB::table('users')->insert([
            [
                'user_name' => 'admin1',
                'password' => bcrypt('password123'),
                'email' => 'admin1@example.com',
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'user_name' => 'john_doe',
                'password' => bcrypt('pass123'),
                'email' => 'john@example.com',
                'role' => 'researcher',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);

        // Insert researchers
        DB::table('researchers')->insert([
            [
                'researcher_id' => 'ESI-2020-001',
                'full_name' => 'Dr. Amine Mansouri',
                'email' => 'a.mansouri@esi.dz',
                'phone' => '+213 550 123456',
                'diploma' => 'PhD in AI',
                'original_institution' => 'University Paris-Saclay',
                'quality' => 'Teacher-Researcher',
                'research_grade' => 'Research Director',
                'researcher_status' => 'Active',
                'hindex' => 25,
                'team' => 'AI Team',
                'dblp_url' => 'https://dblp.org/pid/123',
                'google_scholar_url' => 'https://scholar.google.com/citations?user=123',
                'researchgate_url' => 'https://researchgate.net/profile/amine_mansouri',
                'personal_website_url' => 'https://amine-mansouri.com',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'researcher_id' => 'ESI-2020-002',
                'full_name' => 'Dr. Nadia Khelifi',
                'email' => 'n.khelifi@esi.dz',
                'phone' => '+213 550 234567',
                'diploma' => 'PhD in Networks',
                'original_institution' => 'University of Toronto',
                'quality' => 'Teacher-Researcher',
                'research_grade' => 'Research Fellow',
                'researcher_status' => 'Active',
                'hindex' => 18,
                'team' => 'Networks Team',
                'dblp_url' => 'https://dblp.org/pid/456',
                'google_scholar_url' => 'https://scholar.google.com/citations?user=456',
                'researchgate_url' => 'https://researchgate.net/profile/nadia_khelifi',
                'personal_website_url' => 'https://nadia-khelifi.com',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'researcher_id' => 'ESI-2021-015',
                'full_name' => 'Sofiane Bensalem',
                'email' => 's.bensalem@esi.dz',
                'phone' => '+213 550 345678',
                'diploma' => 'Master in Security',
                'original_institution' => 'ESI',
                'quality' => 'PhD Student',
                'research_grade' => null,
                'researcher_status' => 'Active',
                'hindex' => 3,
                'team' => 'Security Team',
                'dblp_url' => 'https://dblp.org/pid/789',
                'google_scholar_url' => null,
                'researchgate_url' => 'https://researchgate.net/profile/sofiane_bensalem',
                'personal_website_url' => null,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);

        // Insert research supervisions
        DB::table('research_supervisions')->insert([
            [
                'id' => 1,
                'title' => 'Quantum-resistant Cryptography',
                'theme' => 'Security',
                'type' => 'research',
                'status' => 'in_progress',
                'start_date' => '2023-09-01',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => 2,
                'title' => 'Federated Learning for Healthcare',
                'theme' => 'AI',
                'type' => 'research',
                'status' => 'in_progress',
                'start_date' => '2023-10-15',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);

        // Insert research_researcher (pivot table)
        DB::table('research_researcher')->insert([
            [
                'research_supervision_id' => 1,
                'researcher_id' => 'ESI-2020-001',
                'role' => 'team_leader',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'research_supervision_id' => 1,
                'researcher_id' => 'ESI-2021-015',
                'role' => 'member',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'research_supervision_id' => 2,
                'researcher_id' => 'ESI-2020-001',
                'role' => 'member',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'research_supervision_id' => 2,
                'researcher_id' => 'ESI-2020-002',
                'role' => 'team_leader',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);

        // Enable foreign key checks
        Schema::enableForeignKeyConstraints();

        $this->command->info('Database seeded successfully!');
    }
}