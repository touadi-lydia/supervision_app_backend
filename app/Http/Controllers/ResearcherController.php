<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Researcher;
use App\Http\Resources\ResearcherResource;
use App\Http\Resources\SingleResearcherResource; 
use App\Http\Requests\UpdateUserResearcherRequest;
use App\Http\Requests\AddUserResearcherRequest;
use App\Http\Requests\AdminUpdateResearcherRequest;
use Illuminate\Support\Facades\DB;  
use Illuminate\Support\Facades\Hash;
use App\Notifications\AccountUpdatedNotification;
use App\Notifications\SupervisionCreatedNotification;

class ResearcherController extends Controller
{
    public function index(Request $request){
     $query=User::query();
   $query->when($request->has('is_active'), fn($q) =>
    $q->where('is_active', filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN))
);
    $query->when($request->role, fn($q) =>
    $q->whereIn('role', (array) $request->role));

    $ids = $request->query('ids', []);
    if (!empty($ids)) {
    $query->where(function ($q) use ($ids) {
        $q->whereIn('id', $ids);
    });
    }

    // for the get signle user we search for its information in the researchers table and we pass it though another ressource ?
    $exportusers=$query->latest()->get();
    $users = $query->latest()->paginate(10);

    return response()->json([
        'data' => ResearcherResource::collection($users),
        'exportdata'=>ResearcherResource::collection($exportusers),
        'current_page' => $users->currentPage(),
        'last_page' => $users->lastPage(),
    ]);
   }

    public function sendResearchers(){
         $supervisors = User::get(['id', 'first_name', 'last_name'])
        ->map(fn($u) => [
            'id' => $u->id,
            'full_name' => $u->last_name . ' ' . $u->first_name ,
        ]);
        return response()->json([
        'success' => true,
        'data' => $supervisors,
    ]);
    }

    public function show($id){
     
    $user = User::with([
        'researcher.previousResearches'
    ])->findOrFail($id);

     return new SingleResearcherResource($user); 
    }

    //! add a new researcher 
     public function store(AddUserResearcherRequest $request) {
    try {
        DB::beginTransaction();

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'password'   => Hash::make('password'),
            'role'       => $request->role,
            'phone'      => $request->phone,
            'username'   => $request->last_name.'_'.$request->last_name,
            'is_active'  => $request->is_active ?? true,
        ]);

        Researcher::create([
            'researcher_id'        => $request->researcher_id,
            'user_id'              => $user->id,
            'full_name'            => $request->first_name . ' ' . $request->last_name,
            'email'                => $request->email,
            'phone'                => $request->phone,
            'degree'               => $request->degree,
            'research_grade'       => $request->research_grade,
            'role'                 => $request->researcher_status,
            'original_institution' => $request->original_institution,
            'status'               => $request->is_active ? 'active' : 'inactive',
            'hindex'               => $request->hindex,
            'team'                 => $request->team,
            'url_dblp'             => $request->url_dblp,
            'url_google_scholar'   => $request->url_google_scholar,
            'url_researchgate'     => $request->url_researchgate,
            'url_personal'         => $request->url_personal,
        ]);

        DB::commit();

        // Notify the new user about their account creation
        $user->notify(new AccountUpdatedNotification(['Account created', 'Temporary password set']));

        return response()->json([
            'status'  => 'success',
            'message' => 'User and researcher profile created successfully.',
            'data'    => new SingleResearcherResource($user->load('researcher')),
        ], 201);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'status'  => 'error',
            'message' => 'Something went wrong.',
            'errors'  => $e->getMessage(),
        ], 500);
    }
}

     public function update(UpdateUserResearcherRequest $request, $id) {
        try {
            DB::beginTransaction();
                    $user = User::findOrFail($id);

        $userData = [
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'role'       => $request->role,
            'is_active'  => filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN),
        ];

        // only admin can update password
        if ($request->user()->role === 'admin' && $request->filled('password')) {
            $userData['password'] = Hash::make($request->password);}
            // Step 3 - update
            $user->update($userData);
            // Step 2 - update researcher table
            if ($user->researcher) {

                $researcherData = array_filter([
                'full_name'            => $user->first_name . ' ' . $user->last_name,
                'email'                => $request->email,
                'phone'                => $request->phone,
                'degree'               => $request->degree,
                'research_grade'       => $request->research_grade,
                'role'                 => $request->researcher_status,
                'original_institution' => $request->original_institution,
                'url_dblp'             => $request->url_dblp,
                'url_google_scholar'   => $request->url_google_scholar,
                'url_researchgate'     => $request->url_researchgate,
                'url_personal'         => $request->url_personal,
            ]);

            // handle separately
            if ($request->has('team')) {
                $researcherData['team'] = $request->team;
            }

            if ($request->has('hindex')) {
                $researcherData['hindex'] = $request->hindex;
            }

            if ($request->has('is_active')) {
                $isActive = filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN);
                $researcherData['status'] = $isActive ? 'active' : 'inactive';
            }

            $user->researcher->update($researcherData);
            }
            
            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'User updated successfully.',
                'data'    => new SingleResearcherResource($user->load('researcher')),
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Something went wrong.',
                'errors'  => $e->getMessage(),
            ], 500);
        }
    }


    /*
     public function adminupdate(UpdateUserResearcherRequest $request, $id) {
        try {
            DB::beginTransaction();
        $user = User::findOrFail($id);

        $userData = [
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'role'       => $request->role,
            'is_active'  => filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN),
        ];

        // only admin can update password
        if ($request->user()->role === 'admin' && $request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }
            // Step 3 - update
            $user->update($userData);

            // Step 2 - update researcher table
            if ($user->researcher) {

                $researcherData = array_filter([
                'full_name'            => $user->first_name . ' ' . $user->last_name,
                'email'                => $request->email,
                'phone'                => $request->phone,
                'degree'               => $request->degree,
                'research_grade'       => $request->research_grade,
                'role'                 => $request->researcher_status,
                'original_institution' => $request->original_institution,
                'url_dblp'             => $request->url_dblp,
                'url_google_scholar'   => $request->url_google_scholar,
                'url_researchgate'     => $request->url_researchgate,
                'url_personal'         => $request->url_personal,
            ]);

            // handle separately
            if ($request->has('team')) {
                $researcherData['team'] = $request->team;
            }

        // Track changed fields before updating
        $changedFields = [];
        $watchFields = ['first_name', 'last_name', 'email', 'phone', 'role'];
        foreach ($watchFields as $field) {
            if ($request->has($field) && $request->$field != $user->$field) {
                $changedFields[] = ucfirst(str_replace('_', ' ', $field));
            }
        }
        if ($request->has('is_active') && filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN) != $user->is_active) {
            $changedFields[] = 'Account Status';
        }

        // Update user table — no array_filter, use explicit isset checks
        $userData = [
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'role'       => $request->role,
            'is_active'  => filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN),
        ];

        $user->update($userData);

        // Update researcher table if exists
        // Update researcher table if exists
if ($user->researcher) {
    // Capture old values BEFORE update
    $oldResearcher = $user->researcher->only(['degree', 'research_grade', 'original_institution', 'team', 'hindex']);

    $user->researcher->update([
        'full_name'            => $request->first_name . ' ' . $request->last_name,
        'email'                => $request->email,
        'phone'                => $request->phone,
        'degree'               => $request->degree,
        'research_grade'       => $request->research_grade,
        'role'                 => $request->researcher_status,
        'original_institution' => $request->original_institution,
        'hindex'               => $request->hindex,
        'team'                 => $request->team,
        'url_dblp'             => $request->url_dblp,
        'url_google_scholar'   => $request->url_google_scholar,
        'url_researchgate'     => $request->url_researchgate,
        'url_personal'         => $request->url_personal,
        'status'               => filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN) ? 'active' : 'inactive',
    ]);

    // Compare against old values
    $researcherWatchFields = ['degree', 'research_grade', 'original_institution', 'team', 'hindex'];
    foreach ($researcherWatchFields as $field) {
        if ($request->has($field) && $request->$field != $oldResearcher[$field]) {
            $changedFields[] = ucfirst(str_replace('_', ' ', $field));
        }
    }
}

        DB::commit();

        // Send notification if anything changed
        if (!empty($changedFields)) {
            $user->notify(new AccountUpdatedNotification($changedFields));
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'User updated successfully.',
            'data'    => new SingleResearcherResource($user->load('researcher')),
        ], 200);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'status'  => 'error',
            'message' => 'Something went wrong.',
            'errors'  => $e->getMessage(),
        ], 500);
    }
}


}
    
    */

}

