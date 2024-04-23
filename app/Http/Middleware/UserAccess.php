<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
{
    // Check if the user's role matches any of the specified roles
    if (in_array(auth()->user()->roles->role, $roles)) {
        return $next($request);
    }

    // If the user's role does not match any of the specified roles, return a response indicating access denied
    return response()->json(['Anda tidak memiliki akses untuk halaman ini']);
}


}
