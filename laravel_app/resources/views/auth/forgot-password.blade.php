@extends('layouts.guest')

@section('title', 'Forgot Password')

@section('content')
    <h4 class="fw-bold mb-1">Reset your password</h4>
    <p class="text-muted small mb-4">Enter your registered email and we&rsquo;ll send you a password reset link.</p>

    <form method="POST" action="{{ route('password.email') }}" novalidate>
        @csrf
        <div class="mb-4">
            <label for="email" class="form-label small fw-semibold">Email Address</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="you@company.com" required autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
            <i class="bi bi-envelope-paper me-1"></i> Send Reset Link
        </button>
    </form>

    <div class="text-center mt-4 small">
        <a href="{{ route('login') }}" class="text-decoration-none"><i class="bi bi-arrow-left me-1"></i> Back to Sign In</a>
    </div>
@endsection
