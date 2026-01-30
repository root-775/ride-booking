<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireActorId
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $actorId = $request->header('X-Actor-Id');

        if (!$actorId || !ctype_digit((string) $actorId)) {
            return response()->json([
                'message' => 'Missing or invalid X-Actor-Id header.',
            ], 400);
        }

        $request->attributes->set('actor_id', (int) $actorId);

        return $next($request);
    }
}
