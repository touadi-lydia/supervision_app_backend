<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Enum\UserRoles;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();

        // Map the string role names passed in the route to their enum values
        $validRoles = array_map(fn($r) => UserRoles::from($r)->value, $roles);

        if (!$user || !in_array($user->role, $validRoles)) {
            return response()->json([
                'message' => 'Unauthorized. You do not have permission to access this resource.'
            ], 403);
        }

        return $next($request);
    }
}