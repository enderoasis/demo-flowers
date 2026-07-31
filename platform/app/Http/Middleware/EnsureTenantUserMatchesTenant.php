<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantUserMatchesTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $tenant = tenant();

        if (! $user || ! $tenant) {
            abort(403);
        }

        if ($user->role === 'internal_admin') {
            return $next($request);
        }

        if ($user->role === 'tenant_admin' && (int) $user->tenant_id === (int) $tenant->id) {
            return $next($request);
        }

        abort(403, 'Вы не привязаны к этому магазину.');
    }
}
