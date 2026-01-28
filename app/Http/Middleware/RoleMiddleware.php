<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
  public function handle(Request $request, Closure $next, string $roles)
    {
        //this will make sure that any api endpoint you send through this middleware 
        //will be checked for the role
        $user = $request->user();

        if (!$user) {
            //if the sent user is not in the users table 
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $allowedRoles = explode('|', $roles);

        if (!in_array($user->role, $allowedRoles)) {
            ///if it exists in the users table but doesnt have the right role
            return response()->json(['message' => 'Forbidden.'], 403);
        }
        //if it exists/has a role (user is a role by default) so this passes through the middleware
        return $next($request);
    }
}
