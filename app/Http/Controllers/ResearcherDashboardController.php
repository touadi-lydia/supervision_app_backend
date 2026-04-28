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

        $id = $researcher->researcher_id;
        $thisYear = now()->year;
        $lastYear = $thisYear - 1;

        $current = ProjectSupervision::where('supervisor1_id', $id)
                    ->where('status', 'in_progress')->count()
                 + ResearchSupervision::where('supervisor1_id', $id)
                    ->where('status', 'in_progress')->count();

        $total = ProjectSupervision::where('supervisor1_id', $id)->count()
               + ResearchSupervision::where('supervisor1_id', $id)->count();

        $totalInterns = ProjectSupervision::where('supervisor1_id', $id)
                        ->distinct('intern1_id')->count('intern1_id');

        $thisYearCount = ProjectSupervision::where('supervisor1_id', $id)
                            ->whereYear('created_at', $thisYear)->count()
                       + ResearchSupervision::where('supervisor1_id', $id)
                            ->whereYear('created_at', $thisYear)->count();

        $lastYearCount = ProjectSupervision::where('supervisor1_id', $id)
                            ->whereYear('created_at', $lastYear)->count()
                       + ResearchSupervision::where('supervisor1_id', $id)
                            ->whereYear('created_at', $lastYear)->count();

        $vsLastYear = $lastYearCount > 0
            ? round((($thisYearCount - $lastYearCount) / $lastYearCount) * 100)
            : 0;

        $completed = ProjectSupervision::where('supervisor1_id', $id)
                        ->where('status', 'completed')->count()
                   + ResearchSupervision::where('supervisor1_id', $id)
                        ->where('status', 'completed')->count();

        $defenseRate = $total > 0 ? round(($completed / $total) * 100) : 0;

        // Bar chart by type
        $byType = [
            'PFE'      => ProjectSupervision::where('supervisor1_id', $id)->where('type', 'pfe')->count(),
            'Doctorat' => ProjectSupervision::where('supervisor1_id', $id)->where('type', 'doctorat')->count(),
            'Master'   => ProjectSupervision::where('supervisor1_id', $id)->where('type', 'master')->count(),
            'Research' => ResearchSupervision::where('supervisor1_id', $id)->count(),
            'SPE'      => ProjectSupervision::where('supervisor1_id', $id)->where('type', 'spe')->count(),
        ];

        // Line chart by month
        $byMonth = [];
        for ($m = 1; $m <= 12; $m++) {
            $byMonth[] = [
                'month' => $m,
                'count' => ProjectSupervision::where('supervisor1_id', $id)
                            ->whereYear('start_date', $thisYear)
                            ->whereMonth('start_date', $m)->count()
                         + ResearchSupervision::where('supervisor1_id', $id)
                            ->whereYear('start_date', $thisYear)
                            ->whereMonth('start_date', $m)->count(),
            ];
        }

        return response()->json([
            'researcher'               => $researcher,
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

    // GET /api/researcher/supervisions
    public function supervisions(Request $request)
    {
        $researcher = $this->getResearcher($request);

        if (!$researcher) {
            return response()->json(['message' => 'Researcher profile not found'], 404);
        }

        $id = $researcher->researcher_id;

        $project = ProjectSupervision::where('supervisor1_id', $id)
                    ->with(['intern1', 'intern2'])
                    ->get()->map(function ($s) {
                        return [
                            'id'      => $s->id,
                            'title'   => $s->title,
                            'type'    => $s->type,
                            'status'  => $s->status,
                            'intern'  => optional($s->intern1)->first_name . ' ' . optional($s->intern1)->last_name,
                        ];
                    });

        $research = ResearchSupervision::where('supervisor1_id', $id)
                    ->get()->map(function ($s) {
                        return [
                            'id'     => $s->id,
                            'title'  => $s->title,
                            'type'   => 'research',
                            'status' => $s->status,
                            'intern' => null,
                        ];
                    });

        return response()->json($project->merge($research)->values());
    }

    // GET /api/researcher/supervisions-per-year?type=pfe
    public function supervisionsPerYear(Request $request)
    {
        $researcher = $this->getResearcher($request);

        if (!$researcher) {
            return response()->json(['message' => 'Researcher profile not found'], 404);
        }

        $id = $researcher->researcher_id;
        $type = $request->query('type', 'pfe');
        $thisYear = now()->year;

        $byMonth = [];
        for ($m = 1; $m <= 12; $m++) {
            if ($type === 'research') {
                $count = ResearchSupervision::where('supervisor1_id', $id)
                            ->whereYear('start_date', $thisYear)
                            ->whereMonth('start_date', $m)->count();
            } else {
                $count = ProjectSupervision::where('supervisor1_id', $id)
                            ->where('type', $type)
                            ->whereYear('start_date', $thisYear)
                            ->whereMonth('start_date', $m)->count();
            }
            $byMonth[] = ['month' => $m, 'count' => $count];
        }

        return response()->json($byMonth);
    }
}