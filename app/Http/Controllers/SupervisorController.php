<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Resources\SupervisorResource;
use App\Models\Researcher;

class SupervisorController extends Controller
{
   public function index(Request $request){
     $supervisors=Researcher::query();
     //? Filters
    $query->when($request->status, fn($q) =>
        $q->where('satus', 'like', "%{$request->status}%")
    );
    $query->when($request->date_of_creation, fn($q) =>
        $q->where('created_at', 'like', "%{$request->date_of_creation}%")
    );
    $query->when($request->last_modification, fn($q) =>
        $q->where('updated_at', 'like', "%{$request->last_modification}%")
    );
    $query->when($request->last_modification, fn($q) =>
        $q->where('updated_at', 'like', "%{$request->last_modification}%")
    );
    
     return SupervisorResource::collection($supervisors);
   }
   
}
