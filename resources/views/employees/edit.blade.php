@extends('layouts.app')

@section('title', 'Edit Employee: ' . $employee->name)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h4 mb-0">Edit Employee Record (Proforma-A)</h1>
            <small class="text-muted">{{ $employee->name }} (PEN: {{ $employee->pen }})</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('employees.show', $employee) }}" class="btn btn-outline-primary">
                <i class="bi bi-file-earmark-text me-1"></i>View Proforma
            </a>
            <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Back to Directory
            </a>
        </div>
    </div>

    <form action="{{ route('employees.update', $employee) }}" method="POST">
        @csrf
        @method('PUT')

        @include('employees._form', ['employee' => $employee])

        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i>Update Employee Record
            </button>
        </div>
    </form>
@endsection
