<?php

namespace App\Http\Controllers;

use App\Models\Researcher;
use Illuminate\Http\Request;

class ResearcherController extends Controller
{
    public function index(Request $request)
    {
        $researchers = Researcher::query()
            ->when($request->search, fn($q) => $q
                ->where('full_name', 'like', "%{$request->search}%")
                ->orWhere('email', 'like', "%{$request->search}%"))
            ->when($request->role,           fn($q) => $q->where('role', $request->role))
            ->when($request->status,         fn($q) => $q->where('status', $request->status))
            ->when($request->research_grade, fn($q) => $q->where('research_grade', $request->research_grade))
            ->when($request->team,           fn($q) => $q->where('team', $request->team))
            ->paginate(10);

        return response()->json($researchers);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'researcher_id'       => 'required|string|unique:researchers,researcher_id',
            'full_name'           => 'required|string|max:255',
            'email'               => 'required|email|unique:researchers,email',
            'phone'               => 'nullable|string',
            'degree'              => 'nullable|string',
            'original_institution'=> 'nullable|string',
            'role'                => 'required|in:teacher_researcher,researcher,phd_student',
            'research_grade'      => 'nullable|in:research_associate,research_officer,research_director',
            'status'              => 'required|in:active,inactive',
            'hindex'              => 'nullable|integer|min:0',
            'team'                => 'nullable|string',
            'url_dblp'            => 'nullable|string',
            'url_google_scholar'  => 'nullable|string',
            'url_researchgate'    => 'nullable|string',
            'url_personal'        => 'nullable|string',
        ]);

        $researcher = Researcher::create($validated);

        return response()->json([
            'message'    => 'Researcher created successfully',
            'researcher' => $researcher,
        ], 201);
    }

    public function show(string $id)
    {
        $researcher = Researcher::findOrFail($id);
        return response()->json($researcher);
    }

    public function update(Request $request, string $id)
    {
        $researcher = Researcher::findOrFail($id);

        $validated = $request->validate([
            'full_name'           => 'sometimes|string|max:255',
            'email'               => 'sometimes|email|unique:researchers,email,' . $id . ',researcher_id',
            'phone'               => 'sometimes|nullable|string',
            'degree'              => 'sometimes|nullable|string',
            'original_institution'=> 'sometimes|nullable|string',
            'role'                => 'sometimes|in:teacher_researcher,researcher,phd_student',
            'research_grade'      => 'sometimes|nullable|in:research_associate,research_officer,research_director',
            'status'              => 'sometimes|in:active,inactive',
            'hindex'              => 'sometimes|integer|min:0',
            'team'                => 'sometimes|nullable|string',
            'url_dblp'            => 'sometimes|nullable|string',
            'url_google_scholar'  => 'sometimes|nullable|string',
            'url_researchgate'    => 'sometimes|nullable|string',
            'url_personal'        => 'sometimes|nullable|string',
        ]);

        $researcher->update($validated);

        return response()->json([
            'message'    => 'Researcher updated successfully',
            'researcher' => $researcher,
        ]);
    }

    public function destroy(string $id)
    {
        $researcher = Researcher::findOrFail($id);
        $researcher->delete();

        return response()->json(['message' => 'Researcher deleted successfully']);
    }

    public function myResearchers(Request $request)
{
    $user = $request->user();
    $researcher = \App\Models\Researcher::where('email', $user->email)->first();

    if (!$researcher) {
        return response()->json(['message' => 'No researcher profile linked to your account.'], 404);
    }

    $researchers = Researcher::whereHas('projectSupervisions', fn($q) =>
        $q->where('supervisor1_id', $researcher->researcher_id)
          ->orWhere('supervisor2_id', $researcher->researcher_id)
    )->orWhereHas('researchSupervisions', fn($q) =>
        $q->where('supervisor1_id', $researcher->researcher_id)
          ->orWhere('supervisor2_id', $researcher->researcher_id)
    )->get();

    return response()->json($researchers);
}
}