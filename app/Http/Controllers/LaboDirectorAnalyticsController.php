<?php
namespace App\Http\Controllers;

use App\Models\ProjectSupervision;
use App\Models\ResearchSupervision;
use App\Models\Researcher;
use Illuminate\Http\Request;

class LaboDirectorAnalyticsController extends Controller
{
    // GET /api/analytics/stats
    public function stats()
    {
        $thisYear = now()->year;
        $lastYear = $thisYear - 1;

        // Total supervisors
        $totalSupervisors = Researcher::count();
        $lastYearSupervisors = Researcher::whereYear('created_at', $lastYear)->count();
        $thisYearSupervisors = Researcher::whereYear('created_at', $thisYear)->count();
        $vsLastYearSupervisors = $lastYearSupervisors > 0
            ? round((($thisYearSupervisors - $lastYearSupervisors) / $lastYearSupervisors) * 100) : 0;

        // Active supervisors
        $activeSupervisors = Researcher::where('status', 'active')->count();
        $lastYearActive = Researcher::where('status', 'active')
            ->whereYear('created_at', $lastYear)->count();
        $vsLastYearActive = $lastYearActive > 0
            ? round((($activeSupervisors - $lastYearActive) / $lastYearActive) * 100) : 0;

        // Completed supervisions
        $completed = ProjectSupervision::where('status', 'completed')->count()
                   + ResearchSupervision::where('status', 'completed')->count();
        $lastYearCompleted = ProjectSupervision::where('status', 'completed')
                                ->whereYear('created_at', $lastYear)->count()
                           + ResearchSupervision::where('status', 'completed')
                                ->whereYear('created_at', $lastYear)->count();
        $vsLastYearCompleted = $lastYearCompleted > 0
            ? round((($completed - $lastYearCompleted) / $lastYearCompleted) * 100) : 0;

        return response()->json([
            'total_supervisors'          => $totalSupervisors,
            'vs_last_year_supervisors'   => $vsLastYearSupervisors,
            'active_supervisors'         => $activeSupervisors,
            'vs_last_year_active'        => $vsLastYearActive,
            'completed_supervisions'     => $completed,
            'vs_last_year_completed'     => $vsLastYearCompleted,
        ]);
    }

    // GET /api/analytics/by-status
    public function byStatus()
    {
        return response()->json([
            ['name' => 'Completed',  'value' => ProjectSupervision::where('status', 'completed')->count()  + ResearchSupervision::where('status', 'completed')->count()],
            ['name' => 'In Progress','value' => ProjectSupervision::where('status', 'in_progress')->count() + ResearchSupervision::where('status', 'in_progress')->count()],
            ['name' => 'Cancelled',  'value' => ProjectSupervision::where('status', 'cancelled')->count()  + ResearchSupervision::where('status', 'cancelled')->count()],
        ]);
    }

    // GET /api/analytics/by-date-range?start=2025-01-01&end=2025-12-31
    public function byDateRange(Request $request)
    {
        $request->validate([
            'start' => 'required|date',
            'end'   => 'required|date|after_or_equal:start',
        ]);

        $start = $request->query('start');
        $end   = $request->query('end');

        $count = ProjectSupervision::whereBetween('start_date', [$start, $end])->count()
               + ResearchSupervision::whereBetween('start_date', [$start, $end])->count();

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
        $projectKeywords = ProjectSupervision::whereNotNull('key_words')
            ->pluck('key_words');

        // Get keywords from research_supervisions
        $researchKeywords = ResearchSupervision::whereNotNull('key_words')
            ->pluck('key_words');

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