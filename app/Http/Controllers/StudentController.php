<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $students = Student::query()
            ->when($request->search, fn($q) => $q
                ->where('first_name', 'like', "%{$request->search}%")
                ->orWhere('last_name', 'like', "%{$request->search}%")
                ->orWhere('email', 'like', "%{$request->search}%"))
            ->when($request->level,         fn($q) => $q->where('level', $request->level))
            ->when($request->status,        fn($q) => $q->where('status', $request->status))
            ->when($request->academic_year, fn($q) => $q->where('academic_year', $request->academic_year))
            ->paginate(10);

        return response()->json($students);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id'            => 'required|string|unique:students,id',
            'first_name'    => 'required|string|max:255',
            'last_name'     => 'required|string|max:255',
            'email'         => 'required|email|unique:students,email',
            'institution'   => 'nullable|string',
            'level'         => 'required|string',
            'speciality'    => 'nullable|string',
            'academic_year' => 'required|string',
            'status'        => 'required|string',
        ]);

        $student = Student::create($validated);

        return response()->json([
            'message' => 'Student created successfully',
            'student' => $student,
        ], 201);
    }

    public function show(string $id)
    {
        $student = Student::findOrFail($id);
        return response()->json($student);
    }

    public function update(Request $request, string $id)
    {
        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'first_name'    => 'sometimes|string|max:255',
            'last_name'     => 'sometimes|string|max:255',
            'email'         => 'sometimes|email|unique:students,email,' . $id,
            'institution'   => 'sometimes|nullable|string',
            'level'         => 'sometimes|string',
            'speciality'    => 'sometimes|nullable|string',
            'academic_year' => 'sometimes|string',
            'status'        => 'sometimes|string',
        ]);

        $student->update($validated);

        return response()->json([
            'message' => 'Student updated successfully',
            'student' => $student,
        ]);
    }

    public function destroy(string $id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return response()->json(['message' => 'Student deleted successfully']);
    }
}