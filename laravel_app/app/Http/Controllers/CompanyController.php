<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompanyRequest;
use App\Models\Company;
use App\Services\CompanyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function __construct(
        private readonly CompanyService $companyService
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $companies = $request->user()
            ->accessibleCompanies()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('legal_business_name', 'like', "%{$search}%")
                        ->orWhere('gstin', 'like', "%{$search}%")
                        ->orWhere('pan', 'like', "%{$search}%");
                });
            })
            ->withCount('users')
            ->paginate(12)
            ->withQueryString();

        return view('companies.index', [
            'companies' => $companies,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Company::class);

        return view('companies.create');
    }

    public function store(CompanyRequest $request): RedirectResponse
    {
        Gate::authorize('create', Company::class);

        $company = $this->companyService->create($request->user(), $request->validated());

        return redirect()
            ->route('companies.show', $company)
            ->with('success', "Company \"{$company->name}\" created and selected as active.");
    }

    public function show(Company $company): View
    {
        Gate::authorize('view', $company);

        $company->load(['memberships.user', 'memberships.role']);
        $recentLogs = $company->auditLogs()->with('user')->latest('created_at')->limit(10)->get();

        return view('companies.show', [
            'company' => $company,
            'recentLogs' => $recentLogs,
        ]);
    }

    public function edit(Company $company): View
    {
        Gate::authorize('update', $company);

        return view('companies.edit', ['company' => $company]);
    }

    public function update(CompanyRequest $request, Company $company): RedirectResponse
    {
        Gate::authorize('update', $company);

        $this->companyService->update($company, $request->validated(), $request->user());

        return redirect()
            ->route('companies.show', $company)
            ->with('success', "Company \"{$company->name}\" updated successfully.");
    }

    public function destroy(Request $request, Company $company): RedirectResponse|JsonResponse
    {
        Gate::authorize('delete', $company);

        $name = $company->name;
        $this->companyService->delete($company, $request->user());

        if ($request->expectsJson()) {
            return response()->json(['message' => "Company \"{$name}\" deleted successfully."]);
        }

        return redirect()
            ->route('companies.index')
            ->with('success', "Company \"{$name}\" deleted successfully.");
    }

    public function switch(Request $request, Company $company): RedirectResponse|JsonResponse
    {
        Gate::authorize('view', $company);

        $this->companyService->switchActiveCompany($request->user(), $company);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Switched active company to {$company->name}.",
                'company' => $company->only(['id', 'name', 'financial_year', 'currency']),
            ]);
        }

        return back()->with('success', "Switched active company to \"{$company->name}\".");
    }
}
