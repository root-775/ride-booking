<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminKeyMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $expectedKey = config('app.admin_key');

        if (!$expectedKey) {
            abort(403, 'Admin access is not configured.');
        }

        if ($request->session()->get('admin_authenticated') === true) {
            return $next($request);
        }

        $providedKey = $request->query('admin_key');

        if ($providedKey && hash_equals($expectedKey, $providedKey)) {
            $request->session()->put('admin_authenticated', true);

            return $next($request);
        }

        
        abort(403, 'Invalid or missing admin key.');

        return $next($request);
    }
}
