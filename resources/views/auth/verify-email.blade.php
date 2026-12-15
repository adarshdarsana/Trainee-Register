@extends('layouts.guest')

@section('title', 'Verify Email - Training Register')

@section('content')
    <h2 class="h5 fw-semibold mb-2">Verify Email</h2>
    <p class="small text-muted mb-3">
        Thanks for signing up! Please verify your email address by clicking the link we emailed to you.
    </p>

    @if (session('status') === 'verification-link-sent')
        <div class="alert alert-success py-2 small" role="alert">
            A new verification link has been sent to the email address you provided during registration.
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-dark btn-sm">Resend Verification Email</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-link btn-sm text-decoration-none">Log Out</button>
        </form>
    </div>
@endsection
