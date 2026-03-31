<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Researcher;

class ResearcherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $researchers = [
    [
        'researcher_id'        => '90000004',
        'user_id'              => null,
        'full_name'            => 'BELDI Zohra',
        'email'                => 'z_beldi@esi.dz',
        'phone'                => null,
        'diploma'              => 'Ing/Master',
        'original_institution' => 'ESI',
        'quality'              => 'PhD Student',
        'research_grade'       => null,
        'researcher_status'    => 'Active',
        'hindex'               => 1,
        'team'                 => 'EIAH',
        'google_scholar_url'   => 'https://scholar.google.com/citations?user=8QWvtZQAAAAJ',
        'dblp_url'             => null,
        'researchgate_url'     => null,
        'personal_website_url' => null,
    ],
    [
        'researcher_id'        => '2000097',
        'user_id'              => null,
        'full_name'            => 'KERMI Adel',
        'email'                => 'a_kermi@esi.dz',
        'phone'                => null,
        'diploma'              => 'Doctorat',
        'original_institution' => 'ESI',
        'quality'              => 'Teacher-Researcher',
        'research_grade'       => 'Research Fellow',
        'researcher_status'    => 'Active',
        'hindex'               => 5,
        'team'                 => 'Traitement et interpretation des images',
        'google_scholar_url'   => 'https://scholar.google.com/citations?user=1UEZWYAAAAAJ',
        'dblp_url'             => null,
        'researchgate_url'     => null,
        'personal_website_url' => null,
    ],
    [
        'researcher_id'        => '90000007',
        'user_id'              => null,
        'full_name'            => 'TOUAFEK Nesrine',
        'email'                => 'en_touafek@esi.dz',
        'phone'                => null,
        'diploma'              => 'Ing/Master',
        'original_institution' => 'ESI',
        'quality'              => 'PhD Student',
        'research_grade'       => null,
        'researcher_status'    => 'Active',
        'hindex'               => 2,
        'team'                 => 'Sures',
        'google_scholar_url'   => 'https://scholar.google.com/citations?user=hqXqdLsAAAAJ',
        'dblp_url'             => null,
        'researchgate_url'     => null,
        'personal_website_url' => null,
    ],
    [
        'researcher_id'        => '90000009',
        'user_id'              => null,
        'full_name'            => 'GOUMIRI Soumia',
        'email'                => 's_goumiri@esi.dz',
        'phone'                => null,
        'diploma'              => 'Master',
        'original_institution' => 'Univ-Boumerdes',
        'quality'              => 'PhD Student',
        'research_grade'       => null,
        'researcher_status'    => 'Active',
        'hindex'               => 3,
        'team'                 => 'Management des systèmes d\'information',
        'google_scholar_url'   => 'https://scholar.google.com/citations?user=n84UnjcAAAAJ',
        'dblp_url'             => null,
        'researchgate_url'     => null,
        'personal_website_url' => null,
    ],
        ];

        foreach ($researchers as $data) {
            Researcher::create($data);
        }
    }
}
