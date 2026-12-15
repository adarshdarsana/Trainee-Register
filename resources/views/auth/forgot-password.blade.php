@extends('layouts.guest')

@section('title', 'Forgot Password - Training Register')

@section('content')
    <h2 class="h5 fw-semibold mb-2">Forgot Password</h2>
    <p class="small text-muted mb-3">
        Forgot your password? Enter your email address and we will email you a password reset link.
    </p>

    @if (session('status'))
        <div class="alert alert-success py-2 small" role="alert">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                class="form-control @error('email') is-invalid @enderror"
                required
                autofocus
            >
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex justify-content-between align-items-center">
            <a class="small text-decoration-none" href="{{ route('login') }}">Back to login</a>
            <button type="submit" class="btn btn-dark">Email Password Reset Link</button>
        </div>
    </form>
@endsection
