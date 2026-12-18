@extends('layouts.app')

@section('title', 'Profile & Security')

@section('content')
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Profile &amp; Security</h4>
        <p class="text-muted small mb-0">Manage your personal account details and login credentials.</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="vf-card p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-person me-2 text-primary"></i>Account Details</h6>
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold">Full Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                               class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email Address</label>
                        <input type="email" value="{{ $user->email }}" class="form-control" disabled>
                        <div class="form-text">
                            @if ($user->hasVerifiedEmail())
                                <span class="text-success"><i class="bi bi-patch-check-fill me-1"></i>Verified</span>
                            @else
                                <span class="text-warning"><i class="bi bi-exclamation-circle me-1"></i>Pending verification</span>
                            @endif
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="phone" class="form-label small fw-semibold">Phone</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                               class="form-control @error('phone') is-invalid @enderror">
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </form>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="vf-card p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-shield-lock me-2 text-primary"></i>Change Password</h6>
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label small fw-semibold">Current Password</label>
                        <input type="password" id="current_password" name="current_password"
                               class="form-control @error('current_password') is-invalid @enderror" required>
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold">New Password</label>
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label small fw-semibold">Confirm New Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-outline-primary">Update Password</button>
                </form>
            </div>
        </div>
    </div>
@endsection
