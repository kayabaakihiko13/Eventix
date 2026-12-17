<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth('web')->check()) {
            return redirect()->route('admin.login');
        }

        $user = auth('web')->user();

        if (! $user instanceof User || ! $user->isAdmin()) {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}
