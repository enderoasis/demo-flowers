<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            if ($request->is('admin') || $request->is('admin/*')) {
                return redirect()->to('/admin/login');
            }

            return redirect()->to('/internal/login');
        }

        if (! in_array($user->role, $roles, true)) {
            abort(403, 'Недостаточно прав для доступа к разделу.');
        }

        return $next($request);
    }
}
