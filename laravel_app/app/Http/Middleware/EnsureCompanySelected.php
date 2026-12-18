<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCompanySelected
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        // Verify current company is still accessible to the user
        if ($user->current_company_id && $user->hasAccessToCompany($user->current_company_id)) {
            return $next($request);
        }

        // Automatically select the first accessible company if one exists
        $defaultCompany = $user->accessibleCompanies()->first();
        if ($defaultCompany) {
            $user->forceFill(['current_company_id' => $defaultCompany->id])->save();
            return $next($request);
        }

        // If user has no companies yet, allow company creation routes
        if ($request->routeIs('companies.*') || $request->routeIs('profile.*') || $request->routeIs('logout')) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Please create or select an active company first.'], 422);
        }

        return redirect()
            ->route('companies.create')
            ->with('info', 'Welcome! Create your first company to start automating your accounting.');
    }
}
