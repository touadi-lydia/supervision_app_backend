<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Resources\UserResource;
use App\Http\Resources\SingleResearcherResource;

class UserController extends Controller
{
    public function index(Request $request){
     $query=User::query();
     //? Filters
    $query->when($request->is_active, fn($q) =>
        $q->where('is_active', 'like', "%{$request->is_active}%") // we get 1 or 0
    );
    $query->when($request->date_of_creation, fn($q) =>
        $q->where('created_at', 'like', "%{$request->date_of_creation}%")
    );
    $query->when($request->last_modification, fn($q) =>
        $q->where('updated_at', 'like', "%{$request->last_modification}%")
    );

    $query->when($request->role, fn($q) =>
        $q->where('role', 'like', "%{$request->role}%")
    );
    
    // for the get signle user we search for its information in the researchers table and we pass it though another ressource ?
    $users = $query->latest()->paginate(10);

    return response()->json([
        'data' => UserResource::collection($users),
        'current_page' => $users->currentPage(),
        'last_page' => $users->lastPage(),
    ]);

   }
    public function show($id){
     $query = User::query()->findOrFail($id);  // make the relation and inverse relation betweeen the user and researcher id and add this 

     return new SingleResearcherResource($query); 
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
