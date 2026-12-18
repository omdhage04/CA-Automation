@extends('layouts.guest')

@section('title', 'Verify Email')

@section('content')
    <div class="text-center">
        <div class="vf-empty-icon mx-auto mb-3"><i class="bi bi-envelope-check"></i></div>
        <h4 class="fw-bold mb-2">Verify your email address</h4>
        <p class="text-muted small mb-4">
            We&rsquo;ve sent a verification link to your email address. Please click it to activate your account.
        </p>

        <form method="POST" action="{{ route('verification.send') }}" class="d-grid gap-2">
            @csrf
            <button type="submit" class="btn btn-primary py-2 fw-semibold">Resend Verification Email</button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button type="submit" class="btn btn-link btn-sm text-muted text-decoration-none">Sign out</button>
        </form>
    </div>
@endsection
