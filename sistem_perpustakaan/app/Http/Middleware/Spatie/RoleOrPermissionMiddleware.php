<?php

namespace App\Http\Middleware\Spatie;

use Closure;
use Illuminate\Http\Request;
use Spatie\Permission\Exceptions\UnauthorizedException;

class RoleOrPermissionMiddleware
{
    public function handle(Request $request, Closure $next, $roleOrPermission, $guard = null)
    {
        if (! $request->user()) {
            throw UnauthorizedException::notLoggedIn();
        }

        $items = explode('|', $roleOrPermission);

        if (! $request->user()->hasAnyRole($items) &&
            ! $request->user()->hasAnyPermission($items)) {
            throw UnauthorizedException::forRolesOrPermissions($items);
        }

        return $next($request);
    }
}
