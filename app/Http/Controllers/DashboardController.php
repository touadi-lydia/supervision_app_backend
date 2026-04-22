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

        $current = ProjectSupervision::where('status', 'in_progress')->count()
                 + ResearchSupervision::where('status', 'in_progress')->count();

        $total = ProjectSupervision::count() + ResearchSupervision::count();

        $totalInterns = Student::count();

        $thisYearCount = ProjectSupervision::whereYear('created_at', $thisYear)->count()
                       + ResearchSupervision::whereYear('created_at', $thisYear)->count();
        $lastYearCount = ProjectSupervision::whereYear('created_at', $lastYear)->count()
                       + ResearchSupervision::whereYear('created_at', $lastYear)->count();

        $vsLastYear = $lastYearCount > 0
            ? round((($thisYearCount - $lastYearCount) / $lastYearCount) * 100)
            : 0;

        $completed = ProjectSupervision::where('status', 'completed')->count()
                   + ResearchSupervision::where('status', 'completed')->count();

        $defenseRate = $total > 0 ? round(($completed / $total) * 100) : 0;

        // bar chart: array format for frontend
        $byType = [
            ['name' => 'PFE',      'value' => ProjectSupervision::where('type', 'pfe')->count()],
            ['name' => 'Doctorat', 'value' => ProjectSupervision::where('type', 'doctorat')->count()],
            ['name' => 'Master',   'value' => ProjectSupervision::where('type', 'master')->count()],
            ['name' => 'Research', 'value' => ResearchSupervision::count()],
            ['name' => 'SPE',      'value' => ProjectSupervision::where('type', 'spe')->count()],
        ];

        // line chart: by month
        $byMonth = [];
        for ($m = 1; $m <= 12; $m++) {
            $byMonth[] = [
                'month' => $m,
                'count' => ProjectSupervision::whereYear('start_date', $thisYear)->whereMonth('start_date', $m)->count()
                         + ResearchSupervision::whereYear('start_date', $thisYear)->whereMonth('start_date', $m)->count(),
            ];
        }

        return response()->json([
            'current_supervisions'     => $current,
            'total_supervisions'       => $total,
            'total_interns'            => $totalInterns,
            'vs_last_year'             => $vsLastYear,
            'supervisions_in_progress' => $current,
            'defense_rate'             => $defenseRate,
            'by_type'                  => $byType,
            'by_month'                 => $byMonth,
        ]);
    }

    public function topSupervisors()
{
    $supervisors = Researcher::with('user')
        ->withCount(['projectSupervisions', 'researchSupervisions'])
        ->get()
        ->map(function ($r) {
            // Generate username from email if no user linked
            $username = optional($r->user)->username 
                ?? explode('@', $r->email)[0];
            
            $count = $r->project_supervisions_count + $r->research_supervisions_count;
            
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
    $interns = Student::with('supervisions')
        ->latest()
        ->take(5)
        ->get()
        ->map(function ($s) {
            $supervision = $s->supervisions->first();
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
        $type = $request->query('type', 'pfe');
        $thisYear = now()->year;

        $byMonth = [];
        for ($m = 1; $m <= 12; $m++) {
            if ($type === 'research') {
                $count = ResearchSupervision::whereYear('start_date', $thisYear)
                            ->whereMonth('start_date', $m)->count();
            } else {
                $count = ProjectSupervision::where('type', $type)
                            ->whereYear('start_date', $thisYear)
                            ->whereMonth('start_date', $m)->count();
            }
            $byMonth[] = ['month' => $m, 'count' => $count];
        }

        return response()->json($byMonth);
    }
}