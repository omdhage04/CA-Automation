<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckCompanyPermission
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(401, 'Authentication required.');
        }

        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        $company = $request->route('company') ?? $user->currentCompany;

        if (! $company || ! $user->hasCompanyPermission($permission, $company)) {
            abort(403, 'You do not have permission to perform this action for the selected company.');
        }

        return $next($request);
    }
}
