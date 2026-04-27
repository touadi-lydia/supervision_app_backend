<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProjectSupervision;
use App\Models\ResearchSupervision;
use App\Models\Student;
use App\Models\Researcher;

class LandingPageController extends Controller
{
    public function send_numbers(Request $request){
        $nbproject  = ProjectSupervision::count();
        $nbresearch = ResearchSupervision::count();
        $nbresearcher  = Researcher::count();
        
        return response()->json([
        'success' => true,
        'data' => [
            'nb_project'    => $nbproject,
            'nb_research'=>$nbresearch,
            'nb_researchers' => $nbresearcher,

        ]
    ]);
    }

    public function send_supervisors(Request $request){
        
            $supervisors = Researcher::select([
            'full_name','email','status','original_institution'
        ])->get()
        ->map(fn($r) => [
            'full_name'         => $r->full_name,
            'email'              => $r->email,
            'researcher_status' => $r->status,
            'original_institution'=>$r->original_institution,    
        ]);
        return response()->json([
        'supervisors' => $supervisors, 
    ]);
    }

    public function send_supervisions(Request $request){
        
        $projectsupervisions=ProjectSupervision::with([
        'student1:id,first_name,last_name',
        'student2:id,first_name,last_name',
        'supervisor1:researcher_id,full_name',
        'supervisor2:researcher_id,full_name',
        ])->get()->map(fn($s)=>[
        'title' => $s->title,
        'theme' => $s->theme,
        'type'  => $s->type,
        'status' => $s->status,
        'supervisor1'=>$s->supervisor1 ? $s->supervisor1->full_name : null,
        'supervisor2'=>$s->supervisor2 ? $s->supervisor2->full_name : null,
        'student1'=>$s->student1 ? $s->student1->last_name .' '.$s->student1->last_name : null,
        'student2'=>$s->student2 ? $s->student2->last_name .' '.$s->student2->last_name: null,
        ]);

        $researchsupervisions=ResearchSupervision::with([
        'supervisor1:researcher_id,full_name',
        'supervisor2:researcher_id,full_name',
        'researcher1:researcher_id,full_name',
        ])->get()->map(fn($s)=>[
        'title' => $s->title,
        'theme' => $s->theme,
        'type'  => 'research',
        'status' => $s->status,
        'supervisor1'=>$s->supervisor1 ? $s->supervisor1->full_name : null,
        'supervisor2'=>$s->supervisor2 ? $s->supervisor2->full_name : null,
        'student1'=>$s->researcher1 ? $s->researcher1->full_name : null,
         'student2'=> null,
        ]);
        $all = $projectsupervisions->merge($researchsupervisions)->shuffle();

        return response()->json([
        'success' => true,
        'data' => $all,
    ]);
    }
}
