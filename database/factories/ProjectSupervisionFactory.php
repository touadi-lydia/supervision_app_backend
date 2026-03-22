<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\ProjectSupervision;
use App\Models\Researcher;
use App\Models\Student;

class ProjectSupervisionFactory extends Factory
{
    protected $model = ProjectSupervision::class;

    public function definition(): array
    {
        // Get random researcher IDs for supervisors
        $researcherIds = \App\Models\Researcher::pluck('researcher_id')->toArray();
        $supervisor1 = !empty($researcherIds) ? $this->faker->randomElement($researcherIds) : null;
        $supervisor2 = !empty($researcherIds) && $this->faker->boolean(30) ? $this->faker->randomElement($researcherIds) : null;
        
        $studentsIds = \App\Models\Student::pluck('student_id')->toArray();
        $student1 =$this->faker->randomElement($studentsIds);
        $student2 =$this->faker->boolean(30) ? $this->faker->randomElement($researcherIds) : null;
        
        // Handle real_end_date safely
        $realEndDate = null;
        if ($this->faker->boolean(30)) {
            $realEndDate = $this->faker->dateTimeBetween('-6 months', 'now')->format('Y-m-d');
        }
        
        return [
            'supervisor1_id' => $supervisor1,
            'supervisor2_id' => $supervisor2,
            'student1_id' => $student1,
            'student2_id' => $student2,
            'type' => $this->faker->randomElement(['project', 'thesis', 'dissertation']),
            'title' => $this->faker->sentence(8),
            'theme' => $this->faker->randomElement(['AI', 'Security', 'Networks', 'Data Science']),
            'summary' => $this->faker->paragraphs(2, true),
            'key_words' => $this->faker->words(5, true),
            'start_date' => $this->faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'prevented_date' => null,
            'real_end_date' => $realEndDate,
            'status' => $this->faker->randomElement(['planned', 'in_progress', 'completed', 'cancelled', 'postponed']),
        ];
    }
}