@extends('layouts.app')

@section('title', $company->name)

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <a href="{{ route('companies.index') }}" class="small text-decoration-none text-muted">
                <i class="bi bi-arrow-left me-1"></i> Back to Companies
            </a>
            <h4 class="fw-bold mt-2 mb-1">{{ $company->name }}</h4>
            <p class="text-muted small mb-0">{{ $company->legal_business_name ?? 'No legal business name configured' }}</p>
        </div>
        <div class="d-flex gap-2">
            @if (auth()->user()->current_company_id !== $company->id)
                <form method="POST" action="{{ route('companies.switch', $company) }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary">Switch to This Company</button>
                </form>
            @endif
            @can('update', $company)
                <a href="{{ route('companies.edit', $company) }}" class="btn btn-primary">
                    <i class="bi bi-pencil me-1"></i> Edit Company
                </a>
            @endcan
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="vf-card p-4 h-100">
                <h6 class="fw-bold mb-3">Company Profile</h6>
                <dl class="row small mb-0 gy-2">
                    <dt class="col-5 text-muted">GSTIN</dt>
                    <dd class="col-7 font-monospace">{{ $company->gstin ?? '—' }}</dd>
                    <dt class="col-5 text-muted">PAN</dt>
                    <dd class="col-7 font-monospace">{{ $company->pan ?? '—' }}</dd>
                    <dt class="col-5 text-muted">Financial Year</dt>
                    <dd class="col-7">{{ $company->financial_year }}</dd>
                    <dt class="col-5 text-muted">Currency</dt>
                    <dd class="col-7">{{ $company->currency }}</dd>
                    <dt class="col-5 text-muted">State / Country</dt>
                    <dd class="col-7">{{ trim(($company->state ? $company->state.', ' : '').$company->country) }}</dd>
                    <dt class="col-5 text-muted">Contact Email</dt>
                    <dd class="col-7">{{ $company->contact_email ?? '—' }}</dd>
                    <dt class="col-5 text-muted">Contact Number</dt>
                    <dd class="col-7">{{ $company->contact_number ?? '—' }}</dd>
                    <dt class="col-5 text-muted">Address</dt>
                    <dd class="col-7">{{ $company->address ?? '—' }}</dd>
                </dl>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="vf-card p-4 mb-4">
                <h6 class="fw-bold mb-3">Team Members ({{ $company->memberships->count() }})</h6>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Role</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($company->memberships as $member)
                                <tr>
                                    <td>
                                        <div class="fw-medium">{{ $member->user?->name }}</div>
                                        <div class="small text-muted">{{ $member->user?->email }}</div>
                                    </td>
                                    <td><span class="badge bg-primary-subtle text-primary">{{ $member->role?->name }}</span></td>
                                    <td><span class="badge bg-success-subtle text-success">{{ ucfirst($member->status) }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="vf-card p-4">
                <h6 class="fw-bold mb-3">Recent Company Activity</h6>
                @if ($recentLogs->isEmpty())
                    <p class="small text-muted mb-0">No activity recorded yet.</p>
                @else
                    <ul class="list-group list-group-flush small">
                        @foreach ($recentLogs as $log)
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center bg-transparent">
                                <span>
                                    <span class="fw-semibold">{{ $log->user?->name ?? 'System' }}</span>
                                    <span class="text-muted">performed</span>
                                    <code>{{ $log->action }}</code>
                                </span>
                                <span class="text-muted">{{ $log->created_at?->diffForHumans() }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
@endsection
