@extends('layouts.app')

@section('title', 'Edit Employee: ' . $employee->name)

@section('content')
    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="h4 mb-2">Edit Employee: {{ $employee->name }}</h1>
            <p class="text-muted mb-0">Placeholder view — edit form will be implemented in Phase 4.</p>
        </div>
    </div>
@endsection
