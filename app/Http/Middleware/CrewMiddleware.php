<?php

namespace App\Http\Middleware;

use App\Models\Crews;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CrewMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth('crew')->check()) {
            return redirect()->route('crew.login');
        }

        $crew = auth('crew')->user();

        if (! $crew instanceof Crews) {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}
