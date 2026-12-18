@extends('layouts.app')

@section('title', 'Add Company')

@section('content')
    <div class="mb-4">
        <a href="{{ route('companies.index') }}" class="small text-decoration-none text-muted">
            <i class="bi bi-arrow-left me-1"></i> Back to Companies
        </a>
        <h4 class="fw-bold mt-2 mb-1">Add New Company</h4>
        <p class="text-muted small mb-0">Each company maintains completely isolated ledgers, bank statements, vouchers, and reports.</p>
    </div>

    <div class="vf-card p-4" style="max-width: 900px;">
        <form method="POST" action="{{ route('companies.store') }}">
            @csrf
            @include('companies._form')
            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('companies.index') }}" class="btn btn-light border">Cancel</a>
                <button type="submit" class="btn btn-primary px-4">Create Company</button>
            </div>
        </form>
    </div>
@endsection
