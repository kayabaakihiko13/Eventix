<?php

namespace App\Http\Middleware;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserMiddleware
{
    /**
     * handle permasalahan request pada user
     *
     * 
     */
    public function handle(
            Request $request,
            Closure $next): Response
    {
        // check apakah adalah auth web untuk melakukan login
        if(!auth('web')->check()){
            return redirect()->route('admin.login');
        }

        $user = auth('web')->user();

        if(!$user instanceof User || !$user->isUser()){
            abort(403,"Unauthorized");
        }
        return $next($request);
    }
}
