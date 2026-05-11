<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\ProjectSupervision;
use App\Models\ResearchSupervision;
use App\Models\Researcher;
use App\Models\Student;

class DashboardController extends Controller
{
    public function stats()
    {
        $thisYear = now()->year;
        $lastYear = $thisYear - 1;

        $activeInYear = fn($s, $year) =>
        !empty($s->start_date) && !empty($s->real_end_date ?? $s->planned_end_date) &&
        (int) date('Y', strtotime($s->start_date)) <= $year && $year <= (int) date('Y', strtotime($s->real_end_date ?? $s->planned_end_date));

        //? total 
        $total = ProjectSupervision::count() + ResearchSupervision::count();
        $thisYearCount = ProjectSupervision::get()->filter(fn($s) => $activeInYear($s, $thisYear))->count()
        + ResearchSupervision::get()->filter(fn($s) => $activeInYear($s, $thisYear))->count();

        $lastYearCount = ProjectSupervision::get() ->filter(fn($s) => $activeInYear($s, $lastYear))->count()
        + ResearchSupervision::get()->filter(fn($s) => $activeInYear($s, $lastYear))->count();

        //$thisYearCount = ProjectSupervision::whereYear('start_date', $thisYear)->count() + ResearchSupervision::whereYear('start_date', $thisYear)->count();
        //$lastYearCount = ProjectSupervision::whereYear('start_date', $lastYear)->count()+ ResearchSupervision::whereYear('start_date', $lastYear)->count();
         $vsLastYearTotal    = $lastYearCount > 0 ? round((($thisYearCount - $lastYearCount) / $lastYearCount) * 100) : 0;

        //? current  done with the right logic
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

        $current =  $supervisions->count()+$rsupervisions->count();  
        $lastYearCurrent = $last_supervisions->count()+$last_rsupervisions->count();
        $vsLastYearCurrent  = $lastYearCurrent > 0 ? round((($current - $lastYearCurrent) / $lastYearCurrent) * 100) : 0;
        
        //?completed 
        $completed = ProjectSupervision::where('status', 'completed')->count() + ResearchSupervision::where('status', 'completed')->count();
       // $thisYearCompleted = ProjectSupervision::where('status', 'completed') ->whereYear('start_date', $thisYear)->count() + ResearchSupervision::where('status', 'completed') ->whereYear('start_date', $thisYear)->count(); 
        // $lastYearCompleted = ProjectSupervision::where('status', 'completed') ->whereYear('start_date', $lastYear)->count() + ResearchSupervision::where('status', 'completed') ->whereYear('start_date', $lastYear)->count(); 
      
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

    // LAST YEAR COMPLETED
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
        
        //?defence rate 
        $defenseRate = $total > 0 ? round(($completed / $total) * 100) : 0;
        $lastYearDefenseRate = $lastYearCount > 0 ? round(($lastYearCompleted / $lastYearCount) * 100): 0; 
        $vsLastYearDefense  = $lastYearDefenseRate > 0
            ? round((($defenseRate - $lastYearDefenseRate) / $lastYearDefenseRate) * 100) : 0;
       
            //?INTERNS 
        //$totalInterns = Student::count();
        //$lastYearInterns = Student::whereYear('created_at', $lastYear)->count();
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
        

        // bar chart
        $byType = [
            ['name' => 'PFE',      'value' => ProjectSupervision::where('type', 'pfe')->count()],
            ['name' => 'Master',   'value' => ProjectSupervision::where('type', 'master')->count()],
            ['name' => 'Research', 'value' => ResearchSupervision::count()],
            ['name' => 'SPE',      'value' => ProjectSupervision::where('type', 'spe')->count()],
        ];

        return response()->json([
            'current_supervisions'     => $current,
            'vs_last_year_current'     => $vsLastYearCurrent,
            
            'total_supervisions'       => $total,
            'vs_last_year_total'       => $vsLastYearTotal,

            'total_interns'            => $totalInterns,
            'vs_last_year_interns'     => $vsLastYearInterns,

            'defense_rate'             => $defenseRate,
            'vs_last_year_defense'     => $vsLastYearDefense,

            'by_type'                  => $byType,
        ]);
    }

    public function topSupervisors()
    {
        $supervisors = Researcher::with('user')
            ->withCount(['supervisedProjects1', 'supervisedProjects2','supervisedResearch2','supervisedResearch1'])
            ->get()
            ->map(function ($r) {
                $username = optional($r->user)->username
                    ?? explode('@', $r->email)[0];
                $count  = $r->supervised_projects1_count + $r->supervised_projects2_count
                   + $r->supervised_research1_count + $r->supervised_research2_count;
                return [
                    'id'                 => $r->researcher_id,
                    'full_name'          => $r->full_name,
                    'username'           => '@' . $username,
                    'supervisions_count' => $count,
                ];
            })
            ->sortByDesc('supervisions_count')
            ->take(5)
            ->values();

        return response()->json($supervisors);
    }

    public function recentInterns()
    {
        $interns = Student::with('student1','student2')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($s) {
                $supervision = $s->student1?->first() ?? $s->student2?->first();
                return [
                    'id'        => $s->id,
                    'full_name' => $s->first_name . ' ' . $s->last_name,
                    'username'  => '@' . explode('@', $s->email)[0],
                    'type'      => optional($supervision)->type ?? 'pfe',
                ];
            });

        return response()->json($interns);
    }

    public function supervisionsPerYear(Request $request)
{
    $type     = $request->query('type', 'pfe');
    $thisYear = now()->year;

    $byMonth = [];
    for ($m = 1; $m <= 12; $m++) {

        $firstDay = \Carbon\Carbon::create($thisYear, $m, 1)->startOfMonth()->toDateString();
        $lastDay  = \Carbon\Carbon::create($thisYear, $m, 1)->endOfMonth()->toDateString();

        if ($type === 'research') {
            $count = ResearchSupervision::where('start_date', '<=', $lastDay)
                ->where(function($q) use ($firstDay) {
                    $q->where(function($inner) use ($firstDay) {
                        $inner->whereNotNull('real_end_date')
                              ->where('real_end_date', '>=', $firstDay);
                    })
                    ->orWhere(function($inner) use ($firstDay) {
                        $inner->whereNull('real_end_date')
                              ->where('planned_end_date', '>=', $firstDay);
                    });
                })
                ->count();
        } else {
            $count = ProjectSupervision::where('type', $type)
                ->where('start_date', '<=', $lastDay)
                ->where(function($q) use ($firstDay) {
                    $q->where(function($inner) use ($firstDay) {
                        $inner->whereNotNull('real_end_date')
                              ->where('real_end_date', '>=', $firstDay);
                    })
                    ->orWhere(function($inner) use ($firstDay) {
                        $inner->whereNull('real_end_date')
                              ->where('planned_end_date', '>=', $firstDay);
                    });
                })
                ->count();
        }

        $byMonth[] = ['month' => $m, 'count' => $count];
    }

    return response()->json([
        'success' => true,
        'data'    => $byMonth,
    ]);
}

    public function supervisionsPerYear2(Request $request)
{
    $type = $request->query('type', 'pfe');
    $thisYear = now()->year;

    // Load supervisions
    if ($type === 'research') {
        $supervisions = ResearchSupervision::all();
    } else {
        $supervisions = ProjectSupervision::where('type', $type)->get();
    }

    // Filter only supervisions active this year
    $supervisions = $supervisions->filter(function ($s) use ($thisYear) {

        $startYear = (int) date('Y', strtotime($s->start_date));

        $endDate = $s->real_end_date ?? $s->planned_end_date;

        $endYear = (int) date('Y', strtotime($endDate));

        return $startYear <= $thisYear
            && $thisYear <= $endYear;
    });

    $byMonth = [];

    for ($m = 1; $m <= 12; $m++) {

        $count = $supervisions->filter(function ($s) use ($m, $thisYear) {

            $startYear  = (int) date('Y', strtotime($s->start_date));
            $startMonth = (int) date('m', strtotime($s->start_date));

            $endDate = $s->real_end_date ?? $s->planned_end_date;

            $endYear  = (int) date('Y', strtotime($endDate));
            $endMonth = (int) date('m', strtotime($endDate));

            // CASE 1: starts and ends same year
            if ($startYear == $endYear) {
                return $thisYear == $startYear
                    && $startMonth <= $m
                    && $m <= $endMonth;
            }

            // CASE 2: current year is between start/end
            if ($startYear < $thisYear && $thisYear < $endYear) {
                return true;
            }

            // CASE 3: current year is start year
            if ($thisYear == $startYear) {
                return $m >= $startMonth;
            }

            // CASE 4: current year is end year
            if ($thisYear == $endYear) {
                return $m <= $endMonth;
            }

            return false;

        })->count();

        $byMonth[] = [
            'month' => $m,
            'count' => $count
        ];
    }

    return response()->json([
        'success' => true,
        'data' => $byMonth,
    ]);
}

}
