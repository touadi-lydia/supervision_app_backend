<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SupervisionDateSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedProjectSupervisions();
        $this->seedResearchSupervisions();
    }

    /* ---------------- PROJECT SUPERVISIONS ---------------- */
    private function seedProjectSupervisions()
    {
        $projects = DB::table('project_supervisions')->get();

        foreach ($projects as $p) {

            $type = $p->type;

            if ($type === 'pfe') {

                $start = Carbon::create(2025, 9, 1);

                $end = Carbon::create(
                    2026,
                    rand(6, 9),
                    rand(1, 28)
                );

            } elseif ($type === 'spe') {

                $start = Carbon::create(2026, rand(4, 6), 1);

                $end = Carbon::create(
                    2026,
                    rand(9, 10),
                    rand(1, 28)
                );

            } elseif ($type === 'master') {

                $start = Carbon::create(2024, rand(9, 10), 1);

                $end = Carbon::create(2026, rand(6, 9), rand(1, 28));
            }

            // status logic
            $status = $this->getStatus($start, $end);

            DB::table('project_supervisions')
                ->where('id', $p->id)
                ->update([
                    'start_date' => $start,
                    'planned_end_date' => $end,
                    'real_end_date' => $end, // SAME AS REQUESTED
                    'status' => $status,
                ]);
        }
    }

    /* ---------------- RESEARCH SUPERVISIONS ---------------- */
    private function seedResearchSupervisions()
    {
        $research = DB::table('research_supervisions')->get();

        foreach ($research as $r) {

            $start = Carbon::create(2023, rand(1, 12), 1);

            $years = rand(3, 4);

            $end = (clone $start)->addYears($years);

            $status = $this->getStatus($start, $end);

            DB::table('research_supervisions')
                ->where('id', $r->id)
                ->update([
                    'start_date' => $start,
                    'planned_end_date' => $end,
                    'real_end_date' => $end, 
                    'status' => $status,
                ]);
        }
    }

    /* ---------------- STATUS RULES ---------------- */
    private function getStatus($start, $end)
    {
        $now = Carbon::now();

        if ($now->lt($start)) {
            return 'in_progress';
        }

        if ($now->gt($end)) {
            return 'completed';
        }

        // optional randomness for realism
        return match (rand(1, 4)) {
            1 => 'in_progress',
            2 => 'extended',
            3 => 'completed',
            default => 'in_progress',
        };
    }
}