<?php

namespace App\Http\Middleware;

use App\UserRole;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): SymfonyResponse
    {
        if (!$request->user()) {
            return response()->json([
                'success' => false,
                'message' => __('Unauthorized access'),
                'timestamp' => now()->format('Y-m-d H:i:s'),
            ], Response::HTTP_UNAUTHORIZED);
        }

        $userRole = $request->user()->role;

        // Convert string roles to UserRole enums for comparison
        $allowedRoles = collect($roles)->map(function ($role) {
            return match(strtolower($role)) {
                'admin' => UserRole::ADMIN,
                'manager' => UserRole::MANAGER,
                'user' => UserRole::USER,
                default => null
            };
        })->filter();

        if (!$allowedRoles->contains($userRole)) {
            return response()->json([
                'success' => false,
                'message' => __('Access forbidden. Insufficient permissions.'),
                'required_roles' => $roles,
                'user_role' => $userRole->value,
                'timestamp' => now()->format('Y-m-d H:i:s'),
            ], Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}
