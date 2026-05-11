<?php
namespace App\Http\Controllers;

use App\Models\ProjectSupervision;
use App\Models\ResearchSupervision;
use App\Models\Researcher;
use App\Models\Student;
use Illuminate\Http\Request;

class LaboDirectorAnalyticsController extends Controller
{
    // GET /api/analytics/stats
    public function stats()
    {
        $thisYear = now()->year;    $lastYear = $thisYear - 1; 
       $activeInYear = fn($s, $year) =>
        !empty($s->start_date) && !empty($s->real_end_date ?? $s->planned_end_date) &&
        (int) date('Y', strtotime($s->start_date)) <= $year && $year <= (int) date('Y', strtotime($s->real_end_date ?? $s->planned_end_date));
        
        $allProjectSupervisions  = ProjectSupervision::get();
        $allResearchSupervisions = ResearchSupervision::get();
        $thisYearProjectIds = $allProjectSupervisions
            ->filter(fn($s) => $activeInYear($s, $thisYear))
            ->flatMap(fn($s) => array_filter([$s->supervisor1_id, $s->supervisor2_id]))
            ->unique();

        $thisYearResearchIds = $allResearchSupervisions->filter(fn($s) => $activeInYear($s, $thisYear))
            ->flatMap(fn($s) => array_filter([$s->supervisor1_id, $s->supervisor2_id]))->unique();

        $lastYearProjectIds = $allProjectSupervisions->filter(fn($s) => $activeInYear($s, $lastYear))
            ->flatMap(fn($s) => array_filter([$s->supervisor1_id, $s->supervisor2_id]))->unique();

        $lastYearResearchIds = $allResearchSupervisions->filter(fn($s) => $activeInYear($s, $lastYear))
            ->flatMap(fn($s) => array_filter([$s->supervisor1_id, $s->supervisor2_id]))->unique();


        //? total 
        $total = ProjectSupervision::count() + ResearchSupervision::count();
        $thisYearCount = ProjectSupervision::get()->filter(fn($s) => $activeInYear($s, $thisYear))->count()
        + ResearchSupervision::get()->filter(fn($s) => $activeInYear($s, $thisYear))->count();
        $lastYearCount = ProjectSupervision::get() ->filter(fn($s) => $activeInYear($s, $lastYear))->count()
        + ResearchSupervision::get()->filter(fn($s) => $activeInYear($s, $lastYear))->count();
         $vsLastYearTotal    = $lastYearCount > 0 ? round((($thisYearCount - $lastYearCount) / $lastYearCount) * 100) : 0;


         //? current 
        $statuses = ['extended', 'in_progress'];
        $supervisions = ProjectSupervision::whereIn('status', $statuses)->get()
            ->filter(function ($s) use ($thisYear) {
                $startYear = (int) date('Y', strtotime($s->start_date));
                $endDate = $s->real_end_date ?? $s->planned_end_date;
                $endYear = (int) date('Y', strtotime($endDate));
                return $startYear <= $thisYear
                    && $thisYear <= $endYear;
            });

        $last_supervisions=ProjectSupervision::whereIn('status', $statuses)->get()->filter(function ($s) use ($lastYear) {
        $startYear = (int) date('Y', strtotime($s->start_date));
        $endDate = $s->real_end_date ?? $s->planned_end_date;
        $endYear = (int) date('Y', strtotime($endDate));
        return $startYear <= $lastYear && $lastYear <= $endYear;
        
        });

        $rsupervisions = ResearchSupervision::whereIn('status', $statuses)->get()
            ->filter(function ($s) use ($thisYear) {
                $startYear = (int) date('Y', strtotime($s->start_date));
                $endDate = $s->real_end_date ?? $s->planned_end_date;
                $endYear = (int) date('Y', strtotime($endDate));
                return $startYear <= $thisYear
                    && $thisYear <= $endYear;
            });

        $last_rsupervisions=ResearchSupervision::whereIn('status', $statuses)->get()->filter(function ($s) use ($lastYear) {
        $startYear = (int) date('Y', strtotime($s->start_date));
        $endDate = $s->real_end_date ?? $s->planned_end_date;
        $endYear = (int) date('Y', strtotime($endDate));

        return $startYear <= $lastYear && $lastYear <= $endYear;
        });

        $current =  $supervisions->count() + $rsupervisions->count();  
        $lastYearCurrent = $last_supervisions->count()+$last_rsupervisions->count();
        $vsLastYearCurrent  = $lastYearCurrent > 0 ? round((($current - $lastYearCurrent) / $lastYearCurrent) * 100) : 0;
        
        //?completed 
        $completed = ProjectSupervision::where('status', 'completed')->count() + ResearchSupervision::where('status', 'completed')->count();
       
        $thisYearCompleted = ProjectSupervision::where('status', 'completed')->get()
        ->filter(function($s) use ($thisYear) {
            $startYear = (int) date('Y', strtotime($s->start_date));
            $endDate   = $s->real_end_date ?? $s->planned_end_date;
            $endYear   = (int) date('Y', strtotime($endDate));
            return $startYear <= $thisYear && $thisYear <= $endYear;
        })->count()
        + ResearchSupervision::where('status', 'completed')->get()
        ->filter(function($s) use ($thisYear) {
            $startYear = (int) date('Y', strtotime($s->start_date));
            $endDate   = $s->real_end_date ?? $s->planned_end_date;
            $endYear   = (int) date('Y', strtotime($endDate));
            return $startYear <= $thisYear && $thisYear <= $endYear;
        })->count();

    //? LAST YEAR COMPLETED
    $lastYearCompleted = ProjectSupervision::where('status', 'completed')->get()
        ->filter(function($s) use ($lastYear) {
            $startYear = (int) date('Y', strtotime($s->start_date));
            $endDate   = $s->real_end_date ?? $s->planned_end_date;
            $endYear   = (int) date('Y', strtotime($endDate));
            return $startYear <= $lastYear && $lastYear <= $endYear;
        })->count()
        + ResearchSupervision::where('status', 'completed')->get()
        ->filter(function($s) use ($lastYear) {
            $startYear = (int) date('Y', strtotime($s->start_date));
            $endDate   = $s->real_end_date ?? $s->planned_end_date;
            $endYear   = (int) date('Y', strtotime($endDate));
            return $startYear <= $lastYear && $lastYear <= $endYear;
        })->count();

        $vsLastYearCompleted  = $lastYearCompleted > 0 ? round((($thisYearCompleted - $lastYearCompleted) / $lastYearCompleted) * 100) : 0;
    
        //?INTERNS 
        $allInternIds = ProjectSupervision::whereNotNull('intern1_id')->pluck('intern1_id') ->merge(ProjectSupervision::whereNotNull('intern2_id')->pluck('intern2_id'))->unique();
        $totalInterns = $allInternIds->count();

        // ── LAST YEAR SUPERVISED INTERNS
        $lastYearInternIds = ProjectSupervision::get()
            ->filter(fn($s) => $activeInYear($s, $lastYear))
            ->flatMap(fn($s) => array_filter([
                $s->intern1_id,
                $s->intern2_id,
            ]))->unique();

        $lastYearInterns = $lastYearInternIds->count();

        // ── THIS YEAR SUPERVISED INTERNS 
        $thisYearInternIds = ProjectSupervision::get()
            ->filter(fn($s) => $activeInYear($s, $thisYear))
            ->flatMap(fn($s) => array_filter([
                $s->intern1_id,
                $s->intern2_id,
            ])) ->unique();

        $thisYearInterns = $thisYearInternIds->count();
        $vsLastYearInterns  = $lastYearInterns > 0 ? round((($thisYearInterns - $lastYearInterns) / $lastYearInterns) * 100) : 0;
        
        // Total supervisors
        $totalSupervisors = Researcher::where(function ($q) { $q->whereHas('supervisedProjects1')->orWhereHas('supervisedProjects2')->orWhereHas('supervisedResearch1') ->orWhereHas('supervisedResearch2');    })->count(); // add where they're suoervisor 1 or 2 
      
    $lastYearSupervisors = Researcher::all()->filter(function ($r) use ($lastYear, $activeInYear) {
    $supervisions = collect()
        ->merge($r->supervisedProjects1)->merge($r->supervisedProjects2)
        ->merge($r->supervisedResearch1)->merge($r->supervisedResearch2);
    return $supervisions->contains(
        fn($s) => $activeInYear($s, $lastYear)
    ); })->count();
    
    $thisYearSupervisors = $thisYearProjectIds->merge($thisYearResearchIds)->unique()->count();
    $lastYearSupervisors = $lastYearProjectIds->merge($lastYearResearchIds)->unique()->count();
    $vsLastYearSupervisors = $lastYearSupervisors > 0
    ? round((($thisYearSupervisors - $lastYearSupervisors) / $lastYearSupervisors) * 100) : 0;

        // Active supervisors
     $activeSupervisors = Researcher::where('status', 'active')
    ->whereIn('researcher_id', $thisYearProjectIds->merge($thisYearResearchIds)->unique()->toArray())->count();

    $lastYearActive = Researcher::where('status', 'active')
    ->whereIn('researcher_id', $lastYearProjectIds->merge($lastYearResearchIds)->unique()->toArray())->count();

    $vsLastYearActive = $lastYearActive > 0 ? round((($activeSupervisors - $lastYearActive) / $lastYearActive) * 100) : 0;
     
        return response()->json([  
            'current_supervisions'     => $current,
            'vs_last_year_current'     => $vsLastYearCurrent,

            'completed_supervisions'     => $completed,
            'vs_last_year_completed'     => $vsLastYearCompleted,
            
            'total_supervisions'       => $total, 
            'vs_last_year_total'       => $vsLastYearTotal,

            'total_interns'            => $totalInterns,
            'vs_last_year_interns'     => $vsLastYearInterns,

            'total_supervisors'          => $totalSupervisors,
            'vs_last_year_supervisors'   => $vsLastYearSupervisors,

            'active_supervisors'         => $activeSupervisors,
            'vs_last_year_active'        => $vsLastYearActive,     
        ]);

       
    }

    // GET /api/analytics/by-status
    public function byStatus()
    {
        return response()->json([
            ['name' => 'Completed',  'value' => ProjectSupervision::where('status', 'completed')->count()  + ResearchSupervision::where('status', 'completed')->count()],
            ['name' => 'In Progress','value' => ProjectSupervision::where('status', 'in_progress')->count() + ResearchSupervision::where('status', 'in_progress')->count()],
            ['name' => 'Cancelled',  'value' => ProjectSupervision::where('status', 'cancelled')->count()  + ResearchSupervision::where('status', 'cancelled')->count()],
            ['name' => 'extended',  'value' => ProjectSupervision::where('status', 'extended')->count()  + ResearchSupervision::where('status', 'extended')->count()],
        ]);
    }

    public function byType()
    {
        return response()->json([
            ['name' => 'PFE',      'value' => ProjectSupervision::where('type', 'pfe')->count()],
            ['name' => 'Master',   'value' => ProjectSupervision::where('type', 'master')->count()],
            ['name' => 'Research', 'value' => ResearchSupervision::count()],
            ['name' => 'SPE',      'value' => ProjectSupervision::where('type', 'spe')->count()],
        ]);
    }

    // GET /api/analytics/by-date-range?start=2024-04-15&end=2026-12-15
   public function byDateRange(Request $request)
    {
    $request->validate([
        'start' => 'nullable|date',
        'end'   => 'nullable|date|after_or_equal:start',
    ]);

    $start = $request->start ?? now()->toDateString();
    $end   = $request->end ?? now()->toDateString();

    $projects = ProjectSupervision::where('start_date', '<=', $end)
        ->whereRaw('COALESCE(real_end_date, planned_end_date) >= ?', [$start])
        ->get();

    $researches = ResearchSupervision::where('start_date', '<=', $end)
        ->whereRaw('COALESCE(real_end_date, planned_end_date) >= ?', [$start])
        ->get();

    $count = $projects->count() + $researches->count();
    $total = ProjectSupervision::count() + ResearchSupervision::count();

    $percentage = $total > 0 ? round(($count / $total) * 100) : 0;

    return response()->json([
        'count'      => $count,
        'percentage' => $percentage,
        'start'      => $start,
        'end'        => $end,
    ]);
}

    // GET /api/analytics/keywords
    public function keywords()
    {
        $allKeywords = [];

        // Get keywords from project_supervisions
        $projectKeywords = ProjectSupervision::whereNotNull('key_words')->where('key_words', '!=', '') ->pluck('key_words');

        // Get keywords from research_supervisions
        $researchKeywords = ResearchSupervision::whereNotNull('key_words')->where('key_words', '!=', '')->pluck('key_words');

        // Merge and count
        foreach ($projectKeywords->merge($researchKeywords) as $keywordString) {
            $words = array_map('trim', explode(',', $keywordString));
            foreach ($words as $word) {
                if (!empty($word)) {
                    $word = strtolower($word);
                    $allKeywords[$word] = ($allKeywords[$word] ?? 0) + 1;
                }
            }
        }

        // Sort by count and take top 10
        arsort($allKeywords);
        $top10 = array_slice($allKeywords, 0, 10, true);

        $result = array_map(fn($name, $count) => [
            'name'  => $name,
            'count' => $count,
        ], array_keys($top10), array_values($top10));

        return response()->json(array_values($result));
    }
    

    
}