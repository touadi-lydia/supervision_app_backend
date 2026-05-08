<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Resources\ResearchSupervisionResource;
use App\Http\Resources\SingleResearchSupervisionResource;
use App\Models\ResearchSupervision;
use App\Models\Researcher;
use App\Http\Requests\StoreResearchSupervisionRequest;
use App\Notifications\SupervisionCreatedNotification;
use App\Notifications\SupervisionUpdatedNotification;
use App\Models\User;

class ResearchsupervisionController extends Controller
{
   
    public function index(Request $request){
     $query = ResearchSupervision::with([
            'supervisor1', 
            'supervisor2', 
            'researcher1', 
        ]);  /// make these relations oumba3d 
     //? Filters

    $query->when($request->status, fn($q) =>
        $q->where('status',  (array) $request->status) 
    );
    $query->when($request->start_date, fn($q) =>
        $q->where('start_date', '>=', $request->start_date) 
    );
     $query->when($request->prevented_date, fn($q) =>
        $q->where('planned_end_date', '<=', $request->prevented_date) 
    );
    $researchersIds = $request->get('researchersIds', []);
    if (!empty($researchersIds)) {
    $query->where(function ($q) use ($researchersIds) {
        $q->whereIn('researcher1_id', $researchersIds);
    });
    }

    $themes = $request->get('themes', []);
    if (!empty($themes)) { $query->whereIn('theme', $themes); }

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
        'data' => ResearchSupervisionResource::collection($supervisions),
        'exportdata'=>ResearchSupervisionResource::collection($exportsupervisions),
        'current_page' => $supervisions->currentPage(),
        'last_page' => $supervisions->lastPage(),
    ]);

   }
   

   public function myIndex(Request $request) {

    $researcherId = $request->user()->researcher->researcher_id;

    $query = ResearchSupervision::with([
        'supervisor1:researcher_id,full_name',
        'supervisor2:researcher_id,full_name',
    ])->where(function($q) use ($researcherId) {
        $q->where('supervisor1_id', $researcherId)
          ->orWhere('supervisor2_id', $researcherId);
    });

    $query->when($request->status, fn($q) =>
        $q->where('status',  (array) $request->status) 
    );
    $query->when($request->start_date, fn($q) =>
        $q->where('start_date', '>=', $request->start_date) 
    );
     $query->when($request->prevented_date, fn($q) =>
        $q->where('planned_end_date', '<=', $request->prevented_date) 
    );
    $researchersIds = $request->get('researchersIds', []);
    if (!empty($researchersIds)) {
    $query->where(function ($q) use ($researchersIds) {
        $q->whereIn('researcher1_id', $researchersIds);
    });
    }

    $themes = $request->get('themes', []);
    if (!empty($themes)) { $query->whereIn('theme', $themes); }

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
        'data' => ResearchSupervisionResource::collection($supervisions),
        'exportdata'=>ResearchSupervisionResource::collection($exportsupervisions),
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
        ->with('user:id,role,email')
        ->get(['researcher_id', 'email','user_id','full_name'])
        ->map(fn($r) => [
           'id'        => $r->researcher_id,
            'user_id'   => $r->user_id,
            'full_name' => $r->full_name,
            'email'     => $r->email,
            'role'      => $r->user?->role,
        ]);
       $themes = ResearchSupervision::distinct()->whereNotNull('theme')->pluck('theme');

    return response()->json([
        'success' => true,
        'data' => [
            'researchers'    => $researchers,
            'supervisors' => $supervisors,
            'themes' => $themes,
        ]
    ]);
    }
   public function sendResearchersAndPhdStudents() {
    $researchers = Researcher::whereIn('role', ['researcher', 'teacher_researcher'])
        ->get(['researcher_id', 'full_name', 'email'])
        ->map(fn($r) => [
            'id'        => $r->researcher_id,
            'full_name' => $r->full_name,
            'email'     => $r->email,
        ]);

    $phdStudents = Researcher::where('role', 'phd_student')
        ->get(['researcher_id', 'full_name', 'email'])
        ->map(fn($r) => [
            'id'        => $r->researcher_id,
            'full_name' => $r->full_name,
            'email'     => $r->email,
        ]);

    return response()->json([
        'success' => true,
        'data'    => [
            'researchers' => $researchers,
            'phd_students' => $phdStudents,
        ]
    ]);
}   

   public function show($id){
     $query = ResearchSupervision::with([
            'supervisor1', 'supervisor2', 'researcher1'
        ])->findOrFail($id);

        return new SingleResearchSupervisionResource($query); 
    }

    public function store(StoreResearchSupervisionRequest $request)
{
    try {
        $supervision = ResearchSupervision::create($request->validated());

        $this->notifySupervisors($supervision, 'created');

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
    
    public function update(StoreResearchSupervisionRequest $request, $id)
{
    try {
        $supervision = ResearchSupervision::findOrFail($id);
        $supervision->update($request->validated());

        $this->notifySupervisors($supervision, 'updated');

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

    //? the resesrchers functions 
    public function mystore(StoreResearchSupervisionRequest $request)
{
    try {
        $researcherid = $request->user()->researcher->researcher_id;
        if ($request->supervisor1_id !== $researcherid && $request->supervisor2_id !== $researcherid) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validation failed.',
                'errors'  => ['supervisor' => ['You can only add supervisions where you remain a supervisor or co-supervisor.']],
            ], 403);
        }

        $supervision = ResearchSupervision::create($request->validated());

        $this->notifySupervisors($supervision, 'created');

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
    
    public function myupdate(StoreResearchSupervisionRequest $request, $id)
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

        $supervision = ResearchSupervision::findOrFail($id);
        $supervision->update($request->validated());

        $this->notifySupervisors($supervision, 'updated');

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

    private function notifySupervisors(ResearchSupervision $supervision, string $action): void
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
                ? new SupervisionCreatedNotification($supervision, 'research')
                : new SupervisionUpdatedNotification($supervision, 'research');

            $researcher->user->notify($notification);
        }
    }
}

}
