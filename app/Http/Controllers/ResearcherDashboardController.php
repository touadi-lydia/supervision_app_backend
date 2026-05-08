<?php
namespace App\Http\Controllers;

use App\Models\Researcher;
use App\Models\ProjectSupervision;
use App\Models\ResearchSupervision;
use Illuminate\Http\Request;

class ResearcherDashboardController extends Controller
{
    private function getResearcher(Request $request)
    {
        return Researcher::where('email', $request->user()->email)->first();
    }

    // GET /api/researcher/stats
        public function stats(Request $request)
    {
        $researcher = $this->getResearcher($request);

        if (!$researcher) {
            return response()->json(['message' => 'Researcher profile not found'], 404);
        }

        $id       = $researcher->researcher_id;
        $thisYear = now()->year;
        $lastYear = $thisYear - 1;
        $today    = now()->toDateString();

        $projectSupervisions = ProjectSupervision::where(function ($q) use ($id) {
        $q->where('supervisor1_id', $id)->orWhere('supervisor2_id', $id);
        });

        $researchSupervisions = ResearchSupervision::where(function ($q) use ($id) {
            $q->where('supervisor1_id', $id)->orWhere('supervisor2_id', $id);
            });

        // ? CURRENT  ───────
         $statuses = ['completed', 'in_progress'];
        $supervisions = (clone $projectSupervisions) ->whereIn('status', $statuses) ->get()->filter(fn ($s) =>
        $thisYear >= (int) date('Y', strtotime($s->start_date)) &&
        $thisYear <= (int) date('Y', strtotime($s->real_end_date ?? $s->planned_end_date))
        );

        $rsupervisions = (clone $researchSupervisions)
            ->whereIn('status', $statuses)->get()->filter(fn ($s) =>
        $thisYear >= (int) date('Y', strtotime($s->start_date)) &&
        $thisYear <= (int) date('Y', strtotime($s->real_end_date ?? $s->planned_end_date))
        ); 

        $last_supervisions = (clone $projectSupervisions) ->whereIn('status', $statuses) ->get()->filter(fn ($s) =>
        $thisYear >= (int) date('Y', strtotime($s->start_date)) &&
        $thisYear <= (int) date('Y', strtotime($s->real_end_date ?? $s->planned_end_date))
        );

        $last_rsupervisions = (clone $researchSupervisions)
            ->whereIn('status', $statuses)->get()->filter(fn ($s) =>
        $lastYear >= (int) date('Y', strtotime($s->start_date)) &&
        $lastYear <= (int) date('Y', strtotime($s->real_end_date ?? $s->planned_end_date))
        ); 
        
        $current = $supervisions->count() +$rsupervisions->count();  
        $last_current = $last_supervisions->count() +$last_rsupervisions->count();  
        // ? TOTAL (supervisor1 OR supervisor2) ────────────────
        $total =  $projectSupervisions->count() + $researchSupervisions->count();
        $thisYearCount =(clone $projectSupervisions)->whereYear('start_date', $thisYear)->count() +(clone $researchSupervisions)->whereYear('start_date', $thisYear)->count();
        $lastYearCount =(clone $projectSupervisions)->whereYear('start_date', $lastYear)->count() +(clone $researchSupervisions)->whereYear('start_date', $lastYear)->count();
        $vsLastYearTotal = $lastYearCount > 0 ? round((($thisYearCount - $lastYearCount) / $lastYearCount) * 100): 0;

        //? TOTAL INTERNS (intern1 + intern2, no duplicates) ──
        $intern1Ids = (clone $projectSupervisions)->whereNotNull('intern1_id')->pluck('intern1_id');
        $intern2Ids = (clone $projectSupervisions) ->whereNotNull('intern2_id') ->pluck('intern2_id');

        $totalInterns = $intern1Ids->merge($intern2Ids)->unique()->count() + $researchSupervisions->count();
        $thisYearCountInters1 =(clone $projectSupervisions)->whereYear('start_date', $thisYear)->whereNotNull('intern1_id')->pluck('intern1_id');
        $thisYearCountInters2 =(clone $projectSupervisions)->whereYear('start_date', $thisYear)->whereNotNull('intern2_id')->pluck('intern2_id');
        $thisYearCountInters=$totalInterns = $thisYearCountInters1->merge($thisYearCountInters2)->unique()->count();

         $lastYearCountInters1 =(clone $projectSupervisions)->whereYear('start_date', $thisYear)->whereNotNull('intern1_id')->pluck('intern1_id');
        $lastYearCountInters2 =(clone $projectSupervisions)->whereYear('start_date', $thisYear)->whereNotNull('intern2_id')->pluck('intern2_id');
        $lastYearCountInters=$totalInterns = $thisYearCountInters1->merge($thisYearCountInters2)->unique()->count();
        $vsLastYearTotalInterns = $lastYearCountInters > 0 ? round((($thisYearCountInters - $lastYearCountInters) / $lastYearCount) * 100): 0;


        //? COMPLETED ──────────────────────────
        $completed = (clone $projectSupervisions)->where('status', 'completed')->count() +(clone $researchSupervisions)->where('status', 'completed')->count();
    $thisYearCompleted =(clone $projectSupervisions)->where('status', 'completed')->whereYear('start_date', $thisYear)->count() + (clone $researchSupervisions)->where('status', 'completed')->whereYear('start_date', $thisYear)->count();
    $lastYearCompleted =(clone $projectSupervisions)->where('status', 'completed') ->whereYear('start_date', $lastYear)->count( )+ (clone $researchSupervisions)->where('status', 'completed')->whereYear('start_date', $lastYear)->count();
    $vsLastYearCompleted = $lastYearCompleted > 0? round((($thisYearCompleted - $lastYearCompleted) / $lastYearCompleted) * 100): 0;

        //? BAR CHART BY TYPE ─────────────────────────────────
       $byType = [
        [
            'name' => 'PFE',
            'value' => (clone $projectSupervisions)->where('type', 'pfe')->count()
        ],
        [
            'name' => 'Master',
            'value' => (clone $projectSupervisions)->where('type', 'master')->count()
        ],
        [
            'name' => 'SPE',
            'value' => (clone $projectSupervisions)->where('type', 'spe')->count()
        ],
        [
            'name' => 'Research',
            'value' => $researchSupervisions->count()
        ],
    ];

        // ── LINE CHART BY MONTH (using planned_end_date) ──────
       

        return response()->json([
            'current_supervisions'     => $current,
            'vs_last_year_current'     => $last_current,

            'completed_supervisions'     => $completed,
            'vs_last_year_completed'     => $vsLastYearCompleted,

            'total_supervisions'       => $total,
            'vs_last_year_total' => $vsLastYearTotal,

            'total_interns'            => $totalInterns, 
            'vs_last_year_interns'            => $vsLastYearTotalInterns, 
        
            'by_type'                  => $byType,
        ]);
    }




    public function stats2(Request $request)
    {
        $researcher = $this->getResearcher($request);

        if (!$researcher) {
            return response()->json(['message' => 'Researcher profile not found'], 404);
        }

        $id = $researcher->researcher_id;
        $thisYear = now()->year;
        $thisdate=now();
        $lastYear = $thisYear - 1;

         $projectSupervisions = ProjectSupervision::where(function ($q) use ($id) {
        $q->where('supervisor1_id', $id)
          ->orWhere('supervisor2_id', $id);
            });

        $researchSupervisions = ResearchSupervision::where(function ($q) use ($id) {
            $q->where('supervisor1_id', $id)
            ->orWhere('supervisor2_id', $id);
        });
        

        $total =(clone $projectSupervisions)->count() + (clone $researchSupervisions)->count();
        $thisYearCount =(clone $projectSupervisions)->whereYear('start_date', $thisYear)->count() + (clone $researchSupervisions)->whereYear('start_date', $thisYear)->count();
        $lastYearCount = (clone $projectSupervisions)->whereYear('start_date', $lastYear)->count()+(clone $researchSupervisions)->whereYear('start_date', $lastYear)->count();
        $vsLastYearTotal = $lastYearCount > 0? round((($thisYearCount - $lastYearCount) / $lastYearCount) * 100): 0;

        //? total 
        $total = (clone $projectSupervisions)->count() + (clone $researchSupervisions)->count();
        $thisYearCount = (clone $projectSupervisions)->whereYear('start_date', $thisYear)->count() + (clone $researchSupervisions)->whereYear('start_date', $thisYear)->count();
        $lastYearCount = (clone $projectSupervisions)->whereYear('start_date', $lastYear)->count()+ (clone $researchSupervisions)->whereYear('start_date', $lastYear)->count();
         $vsLastYearTotal    = $lastYearCount > 0
            ? round((($thisYearCount - $lastYearCount) / $lastYearCount) * 100) : 0;

        //? current 
        $current = (clone $projectSupervisions)->where('status', 'in_progress') ->count() + (clone $researchSupervisions)->where('status', 'in_progress') ->count(); 
        $thisYearCurrent = (clone $projectSupervisions)->where('status', 'in_progress') ->whereYear('start_date', $thisYear)->count() + (clone $researchSupervisions)->where('status', 'in_progress') ->whereYear('start_date', $thisYear)->count(); 
        $lastYearCurrent = (clone $projectSupervisions)->where('status', 'in_progress') ->whereYear('start_date', $lastYear)->count() + (clone $researchSupervisions)->where('status', 'in_progress') ->whereYear('start_date', $lastYear)->count(); 
        $vsLastYearCurrent  = $lastYearCurrent > 0
            ? round((($thisYearCurrent - $lastYearCurrent) / $lastYearCurrent) * 100) : 0;
        
        //?completed 
        $completed = (clone $projectSupervisions)->where('status', 'completed')->count() + (clone $researchSupervisions)->where('status', 'completed')->count();
        $thisYearCompleted = (clone $projectSupervisions)->where('status', 'completed') ->whereYear('start_date', $thisYear)->count() + (clone $researchSupervisions)->where('status', 'completed') ->whereYear('start_date', $thisYear)->count(); 
        $LastYearCompleted = (clone $projectSupervisions)->where('status', 'completed') ->whereYear('start_date', $lastYear)->count() + (clone $researchSupervisions)->where('status', 'completed') ->whereYear('start_date', $lastYear)->count(); 
        $vsLastYearCompleted  = $LastYearCompleted > 0
            ? round((($thisYearCompleted - $LastYearCompleted) / $LastYearCompleted) * 100) : 0;
        
        //?defence rate 
        $defenseRate = $total > 0 ? round(($completed / $total) * 100) : 0;
        $lastYearDefenseRate = $lastYearCount > 0 ? round(($lastYearCompleted / $lastYearCount) * 100): 0;
        $vsLastYearDefense  = $lastYearDefenseRate > 0 ; // ??
         
         $projectData = (clone $projectSupervisions)->get();
        $researchData = (clone $researchSupervisions)->get();

        $internIds = collect() ->merge($projectData->pluck('student1_id'))->merge($projectData->pluck('student2_id'))->filter()->unique();
        $totalInterns = $internIds->count() + $researchSupervisions->count();

        /*
         $current = ProjectSupervision::where(function($q) use ($id) {$q->where('supervisor1_id', $id)->orWhere('supervisor2_id', $id);}) 
        ->whereDate('start_date', '<=', $today)->whereRaw('COALESCE(real_end_date, prevented_date) >= ?', [$today])->count() 
        + ResearchSupervision::where(function($q) use ($id) { $q->where('supervisor1_id', $id)->orWhere('supervisor2_id', $id);})
        ->whereDate('start_date', '<=', $today)->whereRaw('COALESCE(real_end_date, prevented_date) >= ?', [$today])->count(); 

        $total = ProjectSupervision::where(function($q) use ($id) {
                            $q->where('supervisor1_id', $id)->orWhere('supervisor2_id', $id);})->count()
                             + ResearchSupervision::where(function($q) use ($id) {
                            $q->where('supervisor1_id', $id)->orWhere('supervisor2_id', $id);})->count(); 

        $supervisions = ProjectSupervision::where(function ($q) use ($id) {
        $q->where('supervisor1_id', $id) ->orWhere('supervisor2_id', $id); })->get();

    $internIds = $supervisions->pluck('intern1_id')->merge($supervisions->pluck('intern2_id'))->filter() ->unique();
    $totalInterns = $internIds->count();

        $thisYearCount = ProjectSupervision::where('supervisor1_id', $id)->whereYear('start_date', $thisYear)->count() + ResearchSupervision::where('supervisor1_id', $id) ->whereYear('start_date', $thisYear)->count();
        $lastYearCount = ProjectSupervision::where('supervisor1_id', $id)  ->whereYear('start_date', $lastYear)->count()   + ResearchSupervision::where('supervisor1_id', $id)->whereYear('start_date', $lastYear)->count();

        $vsLastYear = $lastYearCount > 0 ? round((($thisYearCount - $lastYearCount) / $lastYearCount) * 100) : 0;

        $completed = ProjectSupervision::where(function($q) use ($id) {$q->where('supervisor1_id', $id)->orWhere('supervisor2_id', $id);})->whereRaw('COALESCE(real_end_date, prevented_date) >= ?', [$today])->count() + ResearchSupervision::where(function($q) use ($id) {$q->where('supervisor1_id', $id)->orWhere('supervisor2_id', $id);})->whereRaw('COALESCE(real_end_date, prevented_date) >= ?', [$today])->count();

        $defenseRate = $total > 0 ? round(($completed / $total) * 100) : 0;
        */

        // Bar chart by type //! these are not the current   
        $byType = [
            'PFE'      => ProjectSupervision::where('supervisor1_id', $id)->where('type', 'pfe')->count(),
            'Master'   => ProjectSupervision::where('supervisor1_id', $id)->where('type', 'master')->count(),
            'Research' => ResearchSupervision::where('supervisor1_id', $id)->count(),
            'SPE'      => ProjectSupervision::where('supervisor1_id', $id)->where('type', 'spe')->count(),
        ];  // choose which one is correct 


        return response()->json([
            'current_supervisions'     => $current,
            'vs_last_year_current'     => $vsLastYearCurrent,
            
            'total_supervisions'       => $total,
            'vs_last_year_total'       => $vsLastYearTotal,

            'total_interns'            => $totalInterns,
            'vs_last_year_interns'     => $vsLastYearInterns,

            'defense_rate'             => $defenseRate,
            'vs_last_year_defense'     => $vsLastYearDefense,

            'researcher'               => $researcher,
            
            'total_interns'            => $totalInterns, //
            //'vs_last_year'             => $vsLastYear, 
          //  'supervisions_in_progress' => $current, //!remove it 
            'defense_rate'             => $defenseRate,
            'by_type'                  => $byType,
        ]);
    }

    // GET /api/researcher/supervisions
    public function supervisions(Request $request) // *completed
    {
        $researcher = $this->getResearcher($request);

        if (!$researcher) {
            return response()->json(['message' => 'Researcher profile not found'], 404);
        }

        $id = $researcher->researcher_id;

        $project = ProjectSupervision::where(function($q) use ($id) {
                            $q->where('supervisor1_id', $id)->orWhere('supervisor2_id', $id);})
                    ->with(['student1', 'student2'])
                    ->get()->map(function ($s) {
                        return [
                            'id'      => $s->id,
                            'title'   => $s->title,
                            'type'    => $s->type,
                            'status'  => $s->status,
                            'supervisor'=>$s->supervisor1->full_name,
                            'co-supervisor'=>optional($s->supervisor2)->full_name,
                            'supervisor'=>$s->supervisor1->full_name,
                            'co-supervisor'=>optional($s->supervisor2)->full_name,
                        ];
                    });

        $research = ResearchSupervision::where(function($q) use ($id) {
                            $q->where('supervisor1_id', $id)->orWhere('supervisor2_id', $id);})
                    ->get()->map(function ($s) {
                        return [
                            'id'     => $s->id,
                            'title'  => $s->title,
                            'type'   => 'research',
                            'status' => $s->status,
                            'supervisor'=>$s->supervisor1->full_name,
                            'co-supervisor'=>optional($s->supervisor2)->full_name,
                        ];
                    });

        return response()->json($project->merge($research)->values());
    }

    // GET /api/researcher/supervisions-per-year?type=pfe
    public function supervisionsPerYear(Request $request)  //* normalement completed 
    {
        $researcher = $this->getResearcher($request);

        if (!$researcher) {
            return response()->json(['message' => 'Researcher profile not found'], 404);
        }

        $id = $researcher->researcher_id;
        $type = $request->query('type', 'pfe');
        $thisYear = now()->year;
        $byMonth = [];

         if ($type === 'research') {
        $supervisions = ResearchSupervision::where(function ($q) use ($id) {
            $q->where('supervisor1_id', $id)
            ->orWhere('supervisor2_id', $id);
        })->get();
        } else {
            $supervisions = ProjectSupervision::where('type', $type)
                ->where(function ($q) use ($id) {
                    $q->where('supervisor1_id', $id)
                    ->orWhere('supervisor2_id', $id);
                })->get();
        }

        for ($m = 1; $m <= 12; $m++) {
             
        $count = $supervisions->filter(function ($s) use ($m, $thisYear) {

            $startYear  = (int) date('Y', strtotime($s->start_date));
            $startMonth = (int) date('m', strtotime($s->start_date));

            $endDate = $s->real_end_date ?? $s->planned_end_date;

            $endYear  = (int) date('Y', strtotime($endDate));
            $endMonth = (int) date('m', strtotime($endDate));

            // CASE 1: same year start/end
            if ($startYear == $endYear) {
                return $thisYear == $startYear
                    && $startMonth <= $m
                    && $m <= $endMonth;
            }

            // CASE 2: spans across years
            if ($startYear < $thisYear && $thisYear < $endYear) {
                return true;
            }

            // CASE 3: start year
            if ($thisYear == $startYear) {
                return $m >= $startMonth;
            }

            // CASE 4: end year
            if ($thisYear == $endYear) {
                return $m <= $endMonth;
            }

            return false;

        })->count();

            $byMonth[] = ['month' => $m, 'count' => $count];
        }

        return response()->json($byMonth);
    }

   
}