<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CacheImages
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Apply long cache only for public uploads path
        if ($request->is('uploads/*') || $request->is('storage/uploads/*')) {
            $response->headers->set('Cache-Control', 'public, max-age=31536000, immutable');
        }

        return $response;
    }
}
