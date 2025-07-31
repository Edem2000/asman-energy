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

        if (!$user) {
            throw new HttpException(401, 'Not authenticated');
        }

        $userRole = $user->getRoleNames()->first();

        if (!$userRole) {
            throw new HttpException(403, 'User has no assigned role');
        }
//        dd($userRole);

        // Ролевая иерархия
        $hierarchy = [
            'superadmin' => ['superadmin', 'admin', 'operator'],
            'admin' => ['admin', 'operator'],
            'operator' => ['operator'],
        ];

        $availableRoles = $hierarchy[$userRole] ?? [];

        if (array_intersect($availableRoles, $roles)) {
            return $next($request);
        }

        throw new HttpException(403, 'Access denied');
    }
}
