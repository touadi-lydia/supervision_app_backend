<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class LaboDirectorMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (!$user || !in_array($user->role, ['admin', 'labo_director'])) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }
        return $next($request);
    }
}