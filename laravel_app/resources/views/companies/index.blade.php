@extends('layouts.app')

@section('title', 'Companies')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Companies</h4>
            <p class="text-muted small mb-0">Manage multi-tenant client entities, tax registrations, and active workspaces.</p>
        </div>
        <a href="{{ route('companies.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Add Company
        </a>
    </div>

    <div class="vf-card">
        <div class="p-3 border-bottom d-flex flex-wrap gap-2 justify-content-between align-items-center">
            <form method="GET" action="{{ route('companies.index') }}" class="d-flex gap-2" style="max-width: 380px; width: 100%;">
                <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm"
                       placeholder="Search name, GSTIN, or PAN...">
                <button type="submit" class="btn btn-sm btn-outline-secondary">Search</button>
            </form>
            <span class="small text-muted">{{ $companies->total() }} {{ Str::plural('company', $companies->total()) }}</span>
        </div>

        @if ($companies->isEmpty())
            <div class="vf-empty-state">
                <div class="vf-empty-icon"><i class="bi bi-buildings"></i></div>
                <h6 class="fw-bold text-body mb-1">No companies found</h6>
                <p class="small mb-3">Create your first company to configure ledgers, bank accounts, and automated voucher generation.</p>
                <a href="{{ route('companies.create') }}" class="btn btn-sm btn-primary">Create Company</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Company</th>
                            <th>GSTIN / PAN</th>
                            <th>Financial Year</th>
                            <th>Members</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($companies as $company)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $company->name }}</div>
                                    <div class="small text-muted">{{ $company->legal_business_name ?? $company->state ?? '—' }}</div>
                                </td>
                                <td>
                                    <div class="small font-monospace">{{ $company->gstin ?? 'Not set' }}</div>
                                    <div class="small text-muted font-monospace">{{ $company->pan ?? '—' }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary">{{ $company->financial_year }}</span>
                                    <span class="small text-muted ms-1">{{ $company->currency }}</span>
                                </td>
                                <td>{{ $company->users_count }}</td>
                                <td>
                                    <span class="badge {{ $company->status === 'active' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                        {{ ucfirst($company->status) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        @if (auth()->user()->current_company_id !== $company->id)
                                            <form method="POST" action="{{ route('companies.switch', $company) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-primary" title="Set Active">Switch</button>
                                            </form>
                                        @else
                                            <span class="btn btn-sm btn-primary disabled">Active</span>
                                        @endif
                                        <a href="{{ route('companies.show', $company) }}" class="btn btn-sm btn-light border" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @can('update', $company)
                                            <a href="{{ route('companies.edit', $company) }}" class="btn btn-sm btn-light border" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endcan
                                        @can('delete', $company)
                                            <form method="POST" action="{{ route('companies.destroy', $company) }}"
                                                  data-confirm="Delete company '{{ $company->name }}'? This action can be audited and reversed by support.">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($companies->hasPages())
                <div class="p-3 border-top">
                    {{ $companies->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
