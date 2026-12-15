@extends('layouts.app')

@section('title', 'New Employee Entry (Proforma-A)')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h4 mb-0">New Employee Entry (Proforma-A)</h1>
            <small class="text-muted">Fields marked with <span class="required-star">*</span> are required.</small>
        </div>
        <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back to Directory
        </a>
    </div>

    <form action="{{ route('employees.store') }}" method="POST">
        @csrf

        @include('employees._form')

        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i>Save Employee Record
            </button>
        </div>
    </form>
@endsection
