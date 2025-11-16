<?php

namespace App\Http\Middleware\Spatie;

use Closure;
use Illuminate\Http\Request;
use Spatie\Permission\Exceptions\UnauthorizedException;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $roles)
    {
        if (! $request->user()) {
            throw UnauthorizedException::notLoggedIn();
        }

        // Mendukung multiple roles, misalnya role:admin|petugas
        $roles = is_array($roles) ? $roles : explode('|', $roles);

        if (! $request->user()->hasAnyRole($roles)) {
            throw UnauthorizedException::forRoles($roles);
        }

        return $next($request);
    }
}
