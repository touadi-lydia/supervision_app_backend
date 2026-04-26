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
        
        
        return response()->json([
        'success' => true,
        'data' => [
            'nb_project_supervision'    => $nbproject,
            'nb_supervisors' => $supervisors,
            'nb_researcher_supervision'=>$nbresearch,
        ]
    ]);
    }

    public function send_supervisors(Request $request){
        
        
        return response()->json([
        'success' => true,
        'data' => [
            'nb_supervisors' => $supervisors, 
        ]
    ]);
    }
    public function send_supervisions(Request $request){
        
        
        return response()->json([
        'success' => true,
        'data' => [
            'nb_project_supervision'    => $nbproject,
            'nb_supervisors' => $supervisors,
            'nb_researcher_supervision'=>$nbresearch,
        ]
    ]);
    }
}
