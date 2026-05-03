<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdatestudentRequest;
use App\Http\Resources\StudentResource;
use Carbon\Carbon;

class StudentController extends Controller
{
     public function index(Request $request){

    $query = Student::query();
    // Filters
    $query->when($request->speciality, fn($q) =>
        $q->whereIn('speciality', (array) $request->speciality)
    );

    $query->when($request->level, fn($q) =>
        $q->whereIn('level', (array) $request->level) 
    );

    $query->when($request->status, fn($q) =>
    $q->where('status', $request->status)
    );

    $studentIds = $request->get('ids', []);

    if (!empty($studentIds)) {
        $query->whereIn('id', $studentIds);
    } // it works well ?student_ids[]=49/55177&student_ids[]=02/06995
 
    $exportstudents=$query->latest()->get();
    $students = $query->latest()->paginate(10);

    return response()->json([
        'data' => StudentResource::collection($students),
        'exportdata'=>StudentResource::collection($exportstudents),
        'current_page' => $students->currentPage(),
        'last_page' => $students->lastPage(),
    ]);
}  //sendStudent

public function sendStudent($id){
     
    $user = Student::findOrFail($id);
    $user->academic_year = $user->academic_year ?? now()->year;
     return new StudentResource($user); 
    }

public function sendStudents(){
         $supervisors = Student::get(['id', 'first_name', 'last_name'])
        ->map(fn($u) => [
            'id' => $u->id,
            'full_name' => $u->last_name . ' ' . $u->first_name ,
        ]);
        return response()->json([
        'success' => true,
        'data' => $supervisors,
    ]);
    }


public function store(StoreStudentRequest $request)
    { 
    try {
        $data = $request->validated();
        $data['academic_year'] = $data['academic_year'] ?? Carbon::now()->year;
        $student = Student::create($data);

        return response()->json([
            'status'  => 'success',
            'messtudent created successfully.',
            'data'    => new StudentResource($student),
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Something went wrong.',
            'errors'  => $e->getMessage(),
        ], 500);
    }

    }
    public function update(UpdateStudentRequest $request,$id)
    { 
    try {
        $student = Student::findOrFail($id);
        $data = $request->validated();

        // keep existing value OR set current year if null
        $data['academic_year'] = Carbon::now()->year;

        $student->update($data);
        
        return response()->json([
            'status'  => 'success',
            'message' => 'Student updated successfully.',
            'data'    => new StudentResource($student),
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Something went wrong.',
            'errors'  => $e->getMessage(),
        ], 500);
    }
    
    }

}
