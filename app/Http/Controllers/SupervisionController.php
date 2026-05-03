<?php

namespace App\Http\Controllers;

use App\Models\ProjectSupervision;
use App\Models\ResearchSupervision;
use Illuminate\Http\Request;

class SupervisionController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->type ?? 'project'; // ?type=project or ?type=research

        if ($type === 'research') {
            $data = ResearchSupervision::query()
                ->when($request->status, fn($q) => $q->where('status', $request->status))
                ->when($request->search, fn($q) => $q
                    ->where('title', 'like', "%{$request->search}%")
                    ->orWhere('theme', 'like', "%{$request->search}%"))
                ->paginate(10);
        } else {
            $data = ProjectSupervision::query()
                ->when($request->status, fn($q) => $q->where('status', $request->status))
                ->when($request->type,   fn($q) => $q->where('type', $request->type))
                ->when($request->search, fn($q) => $q
                    ->where('title', 'like', "%{$request->search}%")
                    ->orWhere('theme', 'like', "%{$request->search}%"))
                ->paginate(10);
        }

        return response()->json($data);
    }

    public function store(Request $request)
    {
        $supervisionType = $request->supervision_type ?? 'project';

        if ($supervisionType === 'research') {
            $validated = $request->validate([
                'researcher1_id'   => 'required|string|exists:researchers,researcher_id',
                'supervisor1_id'   => 'required|string|exists:researchers,researcher_id',
                'supervisor2_id'   => 'nullable|string|exists:researchers,researcher_id',
                'title'            => 'required|string',
                'theme'            => 'required|string',
                'summary'          => 'nullable|string',
                'key_words'        => 'nullable|string',
                'start_date'       => 'required|date',
                'planned_end_date' => 'nullable|date',
                'real_end_date'    => 'nullable|date',
                'status'           => 'required|in:completed,in_progress,cancelled,extended',
            ]);
            $supervision = ResearchSupervision::create($validated);
        } else {
            $validated = $request->validate([
                'intern1_id'       => 'required|string|exists:students,id',
                'intern2_id'       => 'nullable|string|exists:students,id',
                'supervisor1_id'   => 'required|string|exists:researchers,researcher_id',
                'supervisor2_id'   => 'nullable|string|exists:researchers,researcher_id',
                'type'             => 'required|in:pfe,spe,master',
                'title'            => 'required|string',
                'theme'            => 'required|string',
                'summary'          => 'nullable|string',
                'key_words'        => 'nullable|string',
                'start_date'       => 'required|date',
                'planned_end_date' => 'nullable|date',
                'real_end_date'    => 'nullable|date',
                'status'           => 'required|in:completed,in_progress,cancelled,extended',
            ]);
            $supervision = ProjectSupervision::create($validated);
        }

        return response()->json([
            'message'     => 'Supervision created successfully',
            'supervision' => $supervision,
        ], 201);
    }

    public function show(string $id)
    {
        // Try project first, then research
        $supervision = ProjectSupervision::find($id) ?? ResearchSupervision::findOrFail($id);
        return response()->json($supervision);
    }

    public function update(Request $request, string $id)
    {
        $supervisionType = $request->supervision_type ?? 'project';

        if ($supervisionType === 'research') {
            $supervision = ResearchSupervision::findOrFail($id);
            $validated = $request->validate([
                'title'            => 'sometimes|string',
                'theme'            => 'sometimes|string',
                'summary'          => 'sometimes|nullable|string',
                'key_words'        => 'sometimes|nullable|string',
                'start_date'       => 'sometimes|date',
                'planned_end_date' => 'sometimes|nullable|date',
                'real_end_date'    => 'sometimes|nullable|date',
                'status'           => 'sometimes|in:completed,in_progress,cancelled,extended',
            ]);
        } else {
            $supervision = ProjectSupervision::findOrFail($id);
            $validated = $request->validate([
                'type'             => 'sometimes|in:pfe,spe,master',
                'title'            => 'sometimes|string',
                'theme'            => 'sometimes|string',
                'summary'          => 'sometimes|nullable|string',
                'key_words'        => 'sometimes|nullable|string',
                'start_date'       => 'sometimes|date',
                'planned_end_date' => 'sometimes|nullable|date',
                'real_end_date'    => 'sometimes|nullable|date',
                'status'           => 'sometimes|in:completed,in_progress,cancelled,extended',
            ]);
        }

        $supervision->update($validated);

        return response()->json([
            'message'     => 'Supervision updated successfully',
            'supervision' => $supervision,
        ]);
    }

    public function destroy(string $id)
    {
        // Try project first, then research
        $supervision = ProjectSupervision::find($id) ?? ResearchSupervision::findOrFail($id);
        $supervision->delete();

        return response()->json(['message' => 'Supervision deleted successfully']);
    }

    public function mySupervisions(Request $request)
{
    $user = $request->user();
    $researcher = \App\Models\Researcher::where('email', $user->email)->first();

    if (!$researcher) {
        return response()->json(['message' => 'No researcher profile linked to your account.'], 404);
    }

    $project = ProjectSupervision::where('supervisor1_id', $researcher->researcher_id)
        ->orWhere('supervisor2_id', $researcher->researcher_id)
        ->get();

    $research = ResearchSupervision::where('supervisor1_id', $researcher->researcher_id)
        ->orWhere('supervisor2_id', $researcher->researcher_id)
        ->get();

    return response()->json([
        'project_supervisions'  => $project,
        'research_supervisions' => $research,
    ]);
}
}