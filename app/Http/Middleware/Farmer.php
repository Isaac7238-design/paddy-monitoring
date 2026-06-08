<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Farmer
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            abort(403, 'Unauthorized. Please login.');
        }
        
        $user = Auth::user();
        
        // Allow both admin and farmer roles
        if (!$user->isAdmin() && !$user->isFarmer()) {
            abort(403, 'Unauthorized. Farmer access required.');
        }

        return $next($request);
    }
}
