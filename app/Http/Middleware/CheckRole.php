<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();
        dump($user);

        if (!$user) {
            throw new HttpException(401, 'Not authenticated');
        }

        // Ролевая иерархия
        $hierarchy = [
            'superadmin' => ['superadmin', 'admin', 'operator'],
            'admin' => ['admin', 'operator'],
            'operator' => ['operator'],
        ];

        $userRole = $user->role;
        $availableRoles = $hierarchy[$userRole] ?? [];

        foreach ($roles as $requiredRole) {
            if (in_array($requiredRole, $availableRoles, true)) {
                return $next($request);
            }
        }

        throw new HttpException(403, 'Access denied');
    }
}
