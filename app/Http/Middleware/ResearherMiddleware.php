<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ReearcherMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (!$user ||  $user->role !== 'supervisor') {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }
        return $next($request);
    }
}