<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Resources\SupervisionResource;
use App\Http\Resources\SingleSupervisionResource;
use App\Models\ProjectSupervision;
use App\Models\Student;
use App\Models\Researcher;
use App\Http\Requests\StoreSupervisionRequest;

class SupervisionController extends Controller
{
    public function index(Request $request){
     $query = ProjectSupervision::with([
            'supervisor1', 
            'supervisor2', 
            'student1', 
            'student2'
        ]);
     //? Filters
   $query->when($request->type, fn($q) =>
    $q->whereIn('type', (array) $request->type)
    ); //projectsupervisions?type[]=project&type[]=thesis

    $query->when($request->status, fn($q) =>
        $q->where('status', 'like', "%{$request->status}%") 
    );
    $query->when($request->start_date, fn($q) =>
        $q->where('start_date', '>=', "%{$request->start_date}%") 
    );
    $query->when($request->end_date, fn($q) =>
        $q->where('real_end_date', '<=', "%{$request->end_date}%") 
    );

    $query->when($request->keywords, function($q) use ($request) {
    $keywords = (array) $request->keywords; 
    $q->where(function($inner) use ($keywords) {
        foreach ($keywords as $keyword) {
            $inner->orWhere('key_words', 'like', "%{$keyword}%");
        }  // not tested 
    });
    });

     $studentIds = $request->query('studentsIds', []);
    if (!empty($studentIds)) {
    $query->where(function ($q) use ($studentIds) {
        $q->whereIn('student1_id', $studentIds)
          ->orWhereIn('student2_id', $studentIds);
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
        'data' => SupervisionResource::collection($supervisions),
        'current_page' => $supervisions->currentPage(),
        'last_page' => $supervisions->lastPage(),
    ]);

   }

   public function filterOptions() { 
    // Students that exist in supervisions
    $students = Student::whereIn('student_id', function($query) {
            $query->select('student1_id')
                  ->from('project_supervisions')
                  ->whereNotNull('student1_id')
                  ->union(
                      \DB::table('project_supervisions')
                         ->select('student2_id')
                         ->whereNotNull('student2_id')
                  );
        })

        ->get(['student_id', 'first_name', 'last_name'])
        ->map(fn($s) => [
            'id'        => $s->student_id,
            'full_name' => $s->first_name . ' ' . $s->last_name,
        ]);

    // Supervisors that exist in supervisions
    $supervisors = Researcher::whereIn('researcher_id', function($query) {
            $query->select('supervisor1_id')
                  ->from('project_supervisions')
                  ->whereNotNull('supervisor1_id')
                  ->union(
                      \DB::table('project_supervisions')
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
            'students'    => $students,
            'supervisors' => $supervisors,
        ]
    ]);
    }

   public function show($id){
     $query = ProjectSupervision::with([
            'supervisor1', 
            'supervisor2', 
            'student1', 
            'student2'
        ])->findOrFail($id);

        return new SingleSupervisionResource($query); 
    }
    public function store(StoreSupervisionRequest $request)
    { 
    try {
        $supervision = ProjectSupervision::create($request->validated());

        return response()->json([
            'status'  => 'success',
            'message' => 'Supervision created successfully.',
            'data'    => new SingleSupervisionResource($supervision),
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Something went wrong.',
            'errors'  => $e->getMessage(),
        ], 500);
    }

    }
    public function update(StoreSupervisionRequest $request,$id)
    { 
    try {
        $supervision = ProjectSupervision::findOrFail($id);
        $supervision->update($request->validated());
        return response()->json([
            'status'  => 'success',
            'message' => 'Supervision updated successfully.',
            'data'    => new SingleSupervisionResource($supervision),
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
