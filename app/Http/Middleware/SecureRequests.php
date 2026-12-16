<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * V produkciji preusmeri na HTTPS. Varnostne glave dodaja nginx.
 */
class SecureRequests
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->secure() && app()->environment('production')) {
            return redirect()->secure($request->getRequestUri(), 301);
        }

        // Varnostne glave dodaja nginx, da veljajo tudi za odgovore brez aplikacije
        // (404, 419, statika), zato jih tu ne podvajamo.
        return $next($request);
    }
}
