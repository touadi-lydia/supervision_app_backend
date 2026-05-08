<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Resources\ProjectSupervisionResource;
use App\Http\Resources\SingleProjectSupervisionResource;
use App\Models\ProjectSupervision;
use App\Models\Student;
use App\Models\Researcher;
use App\Http\Requests\StoreProjectSupervisionRequest;
use App\Notifications\SupervisionCreatedNotification;
use App\Notifications\SupervisionUpdatedNotification;
use App\Models\User;

class ProjectsupervisionController extends Controller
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
        $q->whereIn('status',  (array) $request->status) 
    );
    $query->when($request->start_date, fn($q) =>
        $q->where('start_date', '>=',"$request->start_date") 
    );
    $query->when($request->prevented_date, fn($q) =>
        $q->where('planned_end_date', '<=', $request->prevented_date) 
    );
    $themes = $request->get('themes', []);
    if (!empty($themes)) { $query->whereIn('theme', $themes); }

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
        $q->whereIn('intern1_id', $studentIds)
          ->orWhereIn('intern2_id', $studentIds);
    });
    }
    $supervisorsIds = $request->query('supervisorsIds', []);
    if (!empty($supervisorsIds)) {
    $query->where(function ($q) use ($supervisorsIds) {
        $q->whereIn('supervisor1_id', $supervisorsIds)
          ->orWhereIn('supervisor2_id', $supervisorsIds);
    });
    }
    $exportsupervisions=$query->latest()->get();
    $supervisions = $query->latest()->paginate(10);

    return response()->json([
        'data' => ProjectSupervisionResource::collection($supervisions),
        'exportdata'=>ProjectSupervisionResource::collection($exportsupervisions),
        'current_page' => $supervisions->currentPage(),
        'last_page' => $supervisions->lastPage(),
    ]);

   }

   public function myIndex(Request $request) {

    // get the logged in researcher id
    $researcherId = $request->user()->researcher->researcher_id;

    $query = ProjectSupervision::with([
        'student1:id,first_name,last_name',
        'student2:id,first_name,last_name',
        'supervisor1:researcher_id,full_name',
        'supervisor2:researcher_id,full_name',
    ])->where(function($q) use ($researcherId) {
        // supervisor OR co-supervisor
        $q->where('supervisor1_id', $researcherId)
          ->orWhere('supervisor2_id', $researcherId);
    });

     $query->when($request->type, fn($q) =>
    $q->whereIn('type', (array) $request->type)
    ); //projectsupervisions?type[]=project&type[]=thesis

    $query->when($request->status, fn($q) =>
        $q->whereIn('status',  (array) $request->status) 
    );
    $query->when($request->start_date, fn($q) =>
        $q->where('start_date', '>=',"$request->start_date") 
    );
    $query->when($request->prevented_date, fn($q) =>
        $q->where('planned_end_date', '<=', $request->prevented_date) 
    );
    $themes = $request->get('themes', []);
    if (!empty($themes)) { $query->whereIn('theme', $themes); }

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
        $q->whereIn('intern1_id', $studentIds)
          ->orWhereIn('intern2_id', $studentIds);
    });
    }
    $supervisorsIds = $request->query('supervisorsIds', []);
    if (!empty($supervisorsIds)) {
    $query->where(function ($q) use ($supervisorsIds) {
        $q->whereIn('supervisor1_id', $supervisorsIds)
          ->orWhereIn('supervisor2_id', $supervisorsIds);
    });
    }

    $exportsupervisions=$query->latest()->get();
    $supervisions = $query->latest()->paginate(10);

    return response()->json([
        'data' => ProjectSupervisionResource::collection($supervisions),
        'exportdata'=>ProjectSupervisionResource::collection($exportsupervisions),
        'current_page' => $supervisions->currentPage(),
        'last_page' => $supervisions->lastPage(),
    ]);

    } 

   public function filterOptions() { 
    // Students that exist in supervisions
    $students = Student::whereIn('id', function($query) {
            $query->select('intern1_id')
                  ->from('project_supervisions')
                  ->whereNotNull('intern1_id')
                  ->union(
                      \DB::table('project_supervisions')
                         ->select('intern2_id')
                         ->whereNotNull('intern2_id')
                  );
        })

        ->get(['id', 'first_name', 'last_name'])
        ->map(fn($s) => [
            'id'        => $s->id,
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
        ->with('user:id,role,email')
        ->get(['researcher_id', 'email','user_id','full_name'])
        ->map(fn($r) => [
           'id'        => $r->researcher_id,
            'user_id'   => $r->user_id,
            'full_name' => $r->full_name,
            'email'     => $r->email,
            'role'      => $r->user?->role,
        ]);
        
       $themes = ProjectSupervision::distinct()->whereNotNull('theme')->pluck('theme');

    return response()->json([
        'success' => true,
        'data' => [
            'students'    => $students,
            'supervisors' => $supervisors,
            'themes'=>$themes,
        ]
    ]);
    }
    public function sendResearchers(){
        $supervisors = Researcher::with('user:id,role') 
        ->get(['researcher_id', 'user_id', 'full_name', 'email'])  
        ->map(fn($r) => [
            'id'        => $r->researcher_id,
            'user_id'   => $r->user_id,
            'role'      => $r->user?->role,  
            'full_name' => $r->full_name,
            'email'     => $r->email,
        ]);

        return response()->json([
        'success' => true,
        'data' => $supervisors,
    ]);
    }
    public function sendStudents(){
         $supervisors = Student::get(['id', 'first_name','last_name','email'])
        ->map(fn($r) => [
            'id'        => $r->id,
            'full_name' => $r->first_name.''.$r->last_name,
            'email' => $r->email,
        ]);
        return response()->json([
        'success' => true,
        'data' => $supervisors,
    ]);
    }

   public function show($id){
     $query = ProjectSupervision::with([
            'supervisor1', 
            'supervisor2', 
            'student1', 
            'student2'
        ])->findOrFail($id);

        return new SingleProjectSupervisionResource($query); 
    }
    
    public function store(StoreProjectSupervisionRequest $request)
{
    try {
        $supervision = ProjectSupervision::create($request->validated());

        // Notify supervisor1
        $this->notifySupervisors($supervision, 'created');

        return response()->json([
            'status'  => 'success',
            'message' => 'Supervision created successfully.',
            'data'    => new SingleProjectSupervisionResource($supervision),
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Something went wrong.',
            'errors'  => $e->getMessage(),
        ], 500);
    }
}

    public function update(StoreProjectSupervisionRequest $request, $id)
{
    try {
        $supervision = ProjectSupervision::findOrFail($id);
        $supervision->update($request->validated());

        $this->notifySupervisors($supervision, 'updated');

        return response()->json([
            'status'  => 'success',
            'message' => 'Supervision updated successfully.',
            'data'    => new SingleProjectSupervisionResource($supervision),
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Something went wrong.',
            'errors'  => $e->getMessage(),
        ], 500);
    }
}


       //! methods anly for the supervisor 

    public function mystore(StoreProjectSupervisionRequest $request)
{
    try {
        $researcherid = $request->user()->researcher->researcher_id;
        if ($request->supervisor1_id !== $researcherid && $request->supervisor2_id !== $researcherid) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validation failed.',
                'errors'  => ['supervisor' => ['You can only create supervisions where you are a supervisor or co-supervisor.']],
            ], 403);
        }

        $supervision = ProjectSupervision::create($request->validated());

        $this->notifySupervisors($supervision, 'created');

        return response()->json([
            'status'  => 'success',
            'message' => 'Supervision created successfully.',
            'data'    => new SingleProjectSupervisionResource($supervision),
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Something went wrong.',
            'errors'  => $e->getMessage(),
        ], 500);
    }
}
    public function myupdate(StoreProjectSupervisionRequest $request, $id)
{
    try {
        $newSupervisor1 = $request->supervisor1_id;
        $newSupervisor2 = $request->supervisor2_id;
        $researcherid = $request->user()->researcher->researcher_id;

        if ($newSupervisor1 !== $researcherid && $newSupervisor2 !== $researcherid) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validation failed.',
                'errors'  => ['supervisor' => ['You can only edit supervisions where you remain a supervisor or co-supervisor.']],
            ], 403);
        }

        $supervision = ProjectSupervision::findOrFail($id);
        $supervision->update($request->validated());

        $this->notifySupervisors($supervision, 'updated');

        return response()->json([
            'status'  => 'success',
            'message' => 'Supervision updated successfully.',
            'data'    => new SingleProjectSupervisionResource($supervision),
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Something went wrong.',
            'errors'  => $e->getMessage(),
        ], 500);
    }
}
private function notifySupervisors(ProjectSupervision $supervision, string $action): void
{
    $supervisorIds = array_filter([
        $supervision->supervisor1_id,
        $supervision->supervisor2_id,
    ]);

    $researchers = Researcher::whereIn('researcher_id', $supervisorIds)
        ->whereNotNull('user_id')
        ->with('user')
        ->get();

    foreach ($researchers as $researcher) {
        if ($researcher->user) {
            $notification = $action === 'created'
                ? new SupervisionCreatedNotification($supervision, 'project')
                : new SupervisionUpdatedNotification($supervision, 'project');

            $researcher->user->notify($notification);
        }
    }
}

}
