@extends('layouts.app')

@section('title', 'Proforma-A: ' . $employee->name)

@section('content')
    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="h4 mb-2">Proforma-A View: {{ $employee->name }}</h1>
            <p class="text-muted mb-0">Placeholder view — full printable Proforma-A register will be implemented in Phase 6.</p>
        </div>
    </div>
@endsection
