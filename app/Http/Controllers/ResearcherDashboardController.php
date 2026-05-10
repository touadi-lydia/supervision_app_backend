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

        if (!$researcher) {    return response()->json(['message' => 'Researcher profile not found'], 404);}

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

        // ? CURRENT  in progress and extended
        $statuses = ['in_progress','extended'];
        $supervisions = (clone $projectSupervisions) ->whereIn('status', $statuses) ->get()->filter(fn ($s) =>
        $thisYear >= (int) date('Y', strtotime($s->start_date)) &&
        $thisYear <= (int) date('Y', strtotime($s->real_end_date ?? $s->planned_end_date))
        );

        $rsupervisions = (clone $researchSupervisions)->whereIn('status', $statuses)->get()->filter(fn ($s) =>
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

        //? TOTAL INTERNS (intern1 + intern2, without duplicates) 
        $intern1Ids = (clone $projectSupervisions)->whereNotNull('intern1_id')->pluck('intern1_id');
        $intern2Ids = (clone $projectSupervisions) ->whereNotNull('intern2_id') ->pluck('intern2_id');
        $phdStudentIds = (clone $researchSupervisions)->whereNotNull('researcher1_id') ->pluck('researcher1_id')->unique();

        $totalInterns = $intern1Ids->merge($intern2Ids)->unique()->count() + $phdStudentIds->unique()->count();
        $thisYearCountInters1 =(clone $projectSupervisions)->whereYear('start_date', $thisYear)->whereNotNull('intern1_id')->pluck('intern1_id');
        $thisYearCountInters2 =(clone $projectSupervisions)->whereYear('start_date', $thisYear)->whereNotNull('intern2_id')->pluck('intern2_id');
        $thisphdStudentIds = (clone $researchSupervisions)->whereYear('start_date', $thisYear)->whereNotNull('researcher1_id') ->pluck('researcher1_id')->unique();
        $thisYearCountInters = $thisYearCountInters1->merge($thisYearCountInters2)->unique()->count()+$thisphdStudentIds->unique()->count();

        $lastYearCountInters1 =(clone $projectSupervisions)->whereYear('start_date', $lastYear)->whereNotNull('intern1_id')->pluck('intern1_id');
        $lastYearCountInters2 =(clone $projectSupervisions)->whereYear('start_date', $lastYear)->whereNotNull('intern2_id')->pluck('intern2_id');
        $lastphdStudentIds = (clone $researchSupervisions)->whereYear('start_date', $lastYear)->whereNotNull('researcher1_id') ->pluck('researcher1_id')->unique();
        $lastYearCountInters = $thisYearCountInters1->merge($thisYearCountInters2)->unique()->count()+$lastphdStudentIds->unique()->count();
        $vsLastYearTotalInterns = $lastYearCountInters > 0 ? round((($thisYearCountInters - $lastYearCountInters) / $lastYearCountInters) * 100): 0;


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
            'vs_last_year_interns'  => $vsLastYearTotalInterns, 
        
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