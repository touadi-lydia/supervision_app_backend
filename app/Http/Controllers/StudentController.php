<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdatestudentRequest;
use App\Http\Resources\StudentResource;

class StudentController extends Controller
{
     public function index(Request $request){

    $query = Student::query();
    // Filters
    $query->when($request->speciality, fn($q) =>
        $q->where('speciality', 'like', "%{$request->speciality}%")
    );

    $query->when($request->level, fn($q) =>
        $q->where('level', 'like', "%{$request->level}") 
    );

    $query->when($request->academic_year, fn($q) =>
        $q->where('academic_year', 'like', "%{$request->academic_year}")
    );

    $query->when($request->institution, fn($q) =>
        $q->where('institution', 'like', "%{$request->institution}%")
    ); 
     //! status de merde mahabtch temchi 

    $studentIds = $request->get('student_ids', []);

    if (!empty($studentIds)) {
        $query->whereIn('id', $studentIds);
    } // it works well ?student_ids[]=ESI-2018-598&student_ids[]=ESI-2019-200&student_ids[]=ESI-2019-645 and well b l'id ta3 l'esi 

    $students = $query->latest()->paginate(10);

    return response()->json([
        'data' => StudentResource::collection($students),
        'current_page' => $students->currentPage(),
        'last_page' => $students->lastPage(),
    ]);
}

public function store(StoreStudentRequest $request)
    { 
    try {
        $student = Student::create($request->validated());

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
        $student->update($request->validated());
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
