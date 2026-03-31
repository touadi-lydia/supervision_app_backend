<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Resources\ResearchSupervisionResource;
use App\Http\Resources\SingleResearchSupervisionResource;
use App\Models\ResearchSupervision;
use App\Models\Researcher;
use App\Http\Requests\StoreResearSupervisionRequest;

class ResearchSupervisionController extends Controller
{
     public function index(Request $request){
     $query = ResearchSupervision::with([
            'supervisor1', 
            'supervisor2', 
            'researcher1', 
        ]);  /// make these relations oumba3d 
     //? Filters

    $query->when($request->start_date, fn($q) =>
        $q->where('start_date', '>=', "%{$request->start_date}%") 
    );
    $query->when($request->end_date, fn($q) =>
        $q->where('real_end_date', '<=', "%{$request->end_date}%") 
    );
    $researchersIds = $request->get('researchersIds', []);
    if (!empty($researchersIds)) {
    $query->where(function ($q) use ($researchersIds) {
        $q->whereIn('researcher1_id', $researchersIds);
    });
    }
    $supervisorsIds = $request->query('supervisorsIds', []);
    if (!empty($supervisorsIds)) {
    $query->where(function ($q) use ($supervisorsIds) {
        $q->whereIn('supervisor1_id', $supervisorsIds)
          ->orWhereIn('supervisor2_id', $supervisorsIds);
    });
    }
    
    $supervisions = $query->latest()->paginate(10);

    return response()->json([
        'data' => ResearchSupervisionResource::collection($supervisions),
        'current_page' => $supervisions->currentPage(),
        'last_page' => $supervisions->lastPage(),
    ]);

   }

    public function filterOptions() { 
    // Supervisors and researchers that exist in supervisions
        $researchers = Researcher::whereIn('researcher_id', function($query) {
            $query->select('researcher1_id')
                  ->from('research_supervisions')
                  ->whereNotNull('researcher1_id');
        })
        ->get(['researcher_id', 'full_name'])
        ->map(fn($r) => [
            'id'        => $r->researcher_id,
            'full_name' => $r->full_name,
        ]);

    $supervisors = Researcher::whereIn('researcher_id', function($query) {
            $query->select('supervisor1_id')
                  ->from('research_supervisions')
                  ->whereNotNull('supervisor1_id')
                  ->union(
                      \DB::table('research_supervisions')
                         ->select('supervisor2_id')
                         ->whereNotNull('supervisor2_id')
                  );
        })
        ->get(['researcher_id', 'full_name'])
        ->map(fn($r) => [
            'id'        => $r->researcher_id,
            'full_name' => $r->full_name,
        ]);

    return response()->json([
        'success' => true,
        'data' => [
            'researchers'    => $researchers,
            'supervisors' => $supervisors,
        ]
    ]);
    }

   public function show($id){
     $query = ResearchSupervision::with([
            'supervisor1', 'supervisor2', 'researcher1'
        ])->findOrFail($id);

        return new SingleResearchSupervisionResource($query); 
    }

    public function store(StoreResearSupervisionRequest $request)
    { 
    try {
        $supervision = ResearchSupervision::create($request->validated());

        return response()->json([
            'status'  => 'success',
            'message' => 'Supervision created successfully.',
            'data'    => new SingleResearchSupervisionResource($supervision),
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Something went wrong.',
            'errors'  => $e->getMessage(),
        ], 500);
    }

    }
    public function update(StoreResearSupervisionRequest $request,$id)
    { 
    try {
        $supervision = ResearchSupervision::findOrFail($id);
        $supervision->update($request->validated());
        return response()->json([
            'status'  => 'success',
            'message' => 'Supervision updated successfully.',
            'data'    => new SingleResearchSupervisionResource($supervision),
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Something went wrong.',
            'errors'  => $e->getMessage(),
        ], 500);
    }
    
    }

}