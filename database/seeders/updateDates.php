<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProjectSupervision;
use App\Models\ResearchSupervision;

class updateDates extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $project = ProjectSupervision::all(); 
         foreach ($project as $s) {
        $startDate = fake()->dateTimeBetween('2017-01-01', '2023-01-01');
        $plannedEndDate = fake()->dateTimeBetween($startDate, '2024-06-30');
        $realEndDate = fake()->dateTimeBetween($plannedEndDate, '2025-12-31');

          $s->update([  
                'start_date' => $startDate->format('Y-m-d'),
                'planned_end_date' => $plannedEndDate->format('Y-m-d'),
                'real_end_date' => $realEndDate->format('Y-m-d'),
            ]);   
        }

        $research = ResearchSupervision::all(); 
         foreach ($research as $s) {
        $startDate = fake()->dateTimeBetween('2017-01-01', '2023-01-01');
        $plannedEndDate = fake()->dateTimeBetween($startDate, '2024-06-30');
        $realEndDate = fake()->dateTimeBetween($plannedEndDate, '2025-12-31');

          $s->update([  
                'start_date' => $startDate->format('Y-m-d'),
                'planned_end_date' => $plannedEndDate->format('Y-m-d'),
                'real_end_date' => $realEndDate->format('Y-m-d'),
            ]);   
        }

       $this->command->info('Done! updated the dates ');
    }
}
