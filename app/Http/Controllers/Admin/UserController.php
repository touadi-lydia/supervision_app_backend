<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Researcher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Notifications\AccountUpdatedNotification;

class UserController extends Controller
{
    // GET /api/admin/users
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->search, function ($q) use ($request) {
                $q->where('first_name', 'like', "%{$request->search}%")
                  ->orWhere('last_name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%")
                  ->orWhere('username', 'like', "%{$request->search}%");
            })
            ->when($request->role, function ($q) use ($request) {
                $q->where('role', $request->role);
            })
            ->when($request->status, function ($q) use ($request) {
                $q->where('is_active', $request->status === 'active');
            })
            ->paginate(10);

        return response()->json($users);
    }

    // GET /api/admin/users/{id}
    public function show($id)
    {
        $user = User::findOrFail($id);
        $researcher = Researcher::where('email', $user->email)->first();

        return response()->json([
            'user'       => $user,
            'researcher' => $researcher,
        ]);
    }

    // PUT /api/admin/users/{id}
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $userData = $request->validate([
            'first_name' => 'sometimes|string',
            'last_name'  => 'sometimes|string',
            'phone'      => 'sometimes|string|unique:users,phone,' . $id,
            'username'   => 'sometimes|string|unique:users,username,' . $id,
            'email'      => 'sometimes|email|unique:users,email,' . $id,
            'role'       => 'sometimes|in:supervisor,labo_director,admin,labo_assistant',
            'is_active'  => 'sometimes|boolean',
            'password'   => 'sometimes|string|min:8',
        ]);

        // Track changed fields before updating
        $changedFields = [];
        $watchFields = ['first_name', 'last_name', 'email', 'phone', 'role', 'is_active', 'username'];

        foreach ($watchFields as $field) {
            if (isset($userData[$field]) && $userData[$field] != $user->$field) {
                $label = match($field) {
                    'first_name' => 'First Name',
                    'last_name'  => 'Last Name',
                    'is_active'  => 'Account Status',
                    default      => ucfirst(str_replace('_', ' ', $field)),
                };
                $changedFields[] = $label;
            }
        }

        if (isset($userData['password'])) {
            $changedFields[] = 'Password';
            $userData['password'] = Hash::make($userData['password']);
        }

        $user->update($userData);

        // Update researcher if exists
        $researcher = Researcher::where('email', $user->getOriginal('email') ?? $user->email)->first();
        if ($researcher) {
            $researcherData = $request->validate([
                'full_name'            => 'sometimes|string',
                'degree'               => 'sometimes|string',
                'original_institution' => 'sometimes|string',
                'role'                 => 'sometimes|in:teacher_researcher,researcher,phd_student',
                'research_grade'       => 'sometimes|in:research_associate,research_officer,research_director',
                'status'               => 'sometimes|in:active,inactive',
                'hindex'               => 'sometimes|integer',
                'team'                 => 'sometimes|string',
                'url_dblp'             => 'sometimes|string',
                'url_google_scholar'   => 'sometimes|string',
                'url_researchgate'     => 'sometimes|string',
                'url_personal'         => 'sometimes|string',
            ]);

            // Track researcher field changes
            $researcherWatchFields = ['full_name', 'degree', 'original_institution', 'role', 'research_grade', 'status', 'hindex', 'team'];
            foreach ($researcherWatchFields as $field) {
                if (isset($researcherData[$field]) && $researcherData[$field] != $researcher->$field) {
                    $changedFields[] = ucfirst(str_replace('_', ' ', $field));
                }
            }

            $researcher->update($researcherData);
        }

        // Send notification if anything changed
        if (!empty($changedFields)) {
            $user->notify(new AccountUpdatedNotification($changedFields));
        }

        return response()->json([
            'message'    => 'User updated successfully',
            'user'       => $user,
            'researcher' => $researcher ?? null,
        ]);
    }

    // DELETE /api/admin/users/{id}
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->tokens()->delete();
        $user->update(['is_active' => false]);

        return response()->json(['message' => 'User deactivated successfully']);
    }
}