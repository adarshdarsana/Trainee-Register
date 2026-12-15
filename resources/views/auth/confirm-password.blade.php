@extends('layouts.guest')

@section('title', 'Confirm Password - Training Register')

@section('content')
    <h2 class="h5 fw-semibold mb-2">Confirm Password</h2>
    <p class="small text-muted mb-3">
        This is a secure area of the application. Please confirm your password before continuing.
    </p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input
                id="password"
                type="password"
                name="password"
                class="form-control @error('password') is-invalid @enderror"
                required
                autocomplete="current-password"
            >
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-dark">Confirm</button>
        </div>
    </form>
@endsection
