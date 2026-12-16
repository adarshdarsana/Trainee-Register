@extends('layouts.app')

@section('title', 'Employee Training Directory')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h4 mb-0">Employee Training Directory</h1>
            <small class="text-muted">Proforma-A records ({{ $employees->total() }} total)</small>
        </div>
        @can('create', \App\Models\Employee::class)
            <a href="{{ route('employees.create') }}" class="btn btn-primary">
                <i class="bi bi-person-plus me-1"></i>New Employee Entry
            </a>
        @endcan
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-body py-3">
            @php
                $hasFilters = $search !== '' || $district !== '' || $region !== '' || $executiveStatus !== '';
            @endphp
            <form method="GET" action="{{ route('employees.index') }}" class="row g-2 align-items-center">
                <div class="col-md-4 col-lg-4">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            class="form-control"
                            placeholder="Search Name, PEN, Station, or District..."
                            aria-label="Search employees"
                        >
                    </div>
                </div>
                <div class="col-sm-4 col-md-2">
                    <select name="district" class="form-select" aria-label="Filter by District">
                        <option value="">All Districts</option>
                        @foreach ($districts as $districtOption)
                            <option value="{{ $districtOption }}" @selected($district === $districtOption)>
                                {{ $districtOption }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-4 col-md-2">
                    <select name="region" class="form-select" aria-label="Filter by Region">
                        <option value="">All Regions</option>
                        @foreach ($regions as $regionOption)
                            <option value="{{ $regionOption }}" @selected($region === $regionOption)>
                                {{ $regionOption }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-4 col-md-2">
                    <select name="executive_status" class="form-select" aria-label="Filter by Executive Status">
                        <option value="">All Statuses</option>
                        <option value="Executive" @selected($executiveStatus === 'Executive')>Executive</option>
                        <option value="Non-Executive" @selected($executiveStatus === 'Non-Executive')>Non-Executive</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-dark">
                        <i class="bi bi-funnel me-1"></i>Filter
                    </button>
                    @if ($hasFilters)
                        <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary ms-1">
                            <i class="bi bi-x-circle me-1"></i>Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width: 60px;">Sl. No.</th>
                        <th>PEN</th>
                        <th>Name &amp; Designation</th>
                        <th>Station / Office</th>
                        <th>District &amp; Region</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Trainings</th>
                        <th class="text-center" style="width: 220px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employees as $employee)
                        <tr>
                            <td class="text-center">
                                {{ $employees->firstItem() + $loop->index }}
                            </td>
                            <td class="fw-semibold text-nowrap">{{ $employee->pen }}</td>
                            <td>
                                <div class="fw-semibold">{{ $employee->name }}</div>
                                <small class="text-muted">
                                    {{ $employee->designation }}
                                    @if ($employee->rank_number)
                                        ({{ $employee->rank_number }})
                                    @endif
                                </small>
                            </td>
                            <td>{{ $employee->station_office }}</td>
                            <td>
                                <div>{{ $employee->district }}</div>
                                <small class="text-muted">{{ $employee->region }}</small>
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $employee->executive_status === 'Executive' ? 'bg-primary' : 'bg-secondary' }}">
                                    {{ $employee->executive_status }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill bg-info text-dark">
                                    {{ $employee->trainings_count }}
                                </span>
                            </td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('employees.show', $employee) }}" class="btn btn-sm btn-outline-primary" title="View Proforma-A">
                                    <i class="bi bi-file-earmark-text me-1"></i>Proforma
                                </a>
                                @can('update', $employee)
                                    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                @endcan
                                @can('delete', $employee)
                                    <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="d-inline" onsubmit="return confirm({{ \Illuminate\Support\Js::from("Delete {$employee->name} and all their training records?") }});">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                @if ($hasFilters)
                                    No employee records matched the current search or filters.
                                    <div class="mt-2">
                                        <a href="{{ route('employees.index') }}" class="btn btn-sm btn-outline-secondary">Clear Filters</a>
                                    </div>
                                @else
                                    No employee records found yet.
                                    @can('create', \App\Models\Employee::class)
                                        <div class="mt-2">
                                            <a href="{{ route('employees.create') }}" class="btn btn-sm btn-primary">Add First Employee</a>
                                        </div>
                                    @endcan
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($employees->hasPages())
            <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                <small class="text-muted">
                    Showing {{ $employees->firstItem() }} to {{ $employees->lastItem() }} of {{ $employees->total() }} entries
                </small>
                <div>
                    {{ $employees->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
@endsection
