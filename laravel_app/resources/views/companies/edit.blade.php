@extends('layouts.app')

@section('title', 'Edit Company')

@section('content')
    <div class="mb-4">
        <a href="{{ route('companies.show', $company) }}" class="small text-decoration-none text-muted">
            <i class="bi bi-arrow-left me-1"></i> Back to {{ $company->name }}
        </a>
        <h4 class="fw-bold mt-2 mb-1">Edit Company Profile</h4>
        <p class="text-muted small mb-0">All changes are recorded in the company audit trail.</p>
    </div>

    <div class="vf-card p-4" style="max-width: 900px;">
        <form method="POST" action="{{ route('companies.update', $company) }}">
            @csrf
            @method('PUT')
            @include('companies._form', ['company' => $company])
            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('companies.show', $company) }}" class="btn btn-light border">Cancel</a>
                <button type="submit" class="btn btn-primary px-4">Save Changes</button>
            </div>
        </form>
    </div>
@endsection
