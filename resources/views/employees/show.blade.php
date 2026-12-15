@extends('layouts.app')

@section('title', 'Proforma-A: ' . $employee->name)

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
        <div>
            <h1 class="h4 mb-0">Training Register (Proforma-A)</h1>
            <small class="text-muted">{{ $employee->name }} — PEN: {{ $employee->pen }}</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Back
            </a>
            @can('update', $employee)
                <a href="{{ route('employees.edit', $employee) }}" class="btn btn-outline-primary">
                    <i class="bi bi-pencil me-1"></i>Edit
                </a>
            @endcan
            <button type="button" class="btn btn-dark" onclick="window.print()">
                <i class="bi bi-printer me-1"></i>Print Proforma-A
            </button>
        </div>
    </div>

    <div class="register-sheet border rounded p-3 shadow-sm">
        <div class="text-center mb-3">
            <h1 class="h5 fw-bold text-uppercase mb-1">Training Register — Proforma-A</h1>
            <div class="small text-muted">Individual Employee Training Record</div>
        </div>

        {{-- Section I: Employee Particulars (Items 1-14 + Remarks) --}}
        <div class="mb-4">
            <h2 class="h6 fw-bold text-uppercase mb-2">I. Particulars of the Employee</h2>
            <table class="register-table">
                <thead>
                    <tr>
                        <th style="width: 55px;">Sl. No.</th>
                        <th colspan="2" style="width: 30%;">Particulars</th>
                        <th style="width: 45%;">Details</th>
                        <th style="width: 20%;">Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center">1</td>
                        <td colspan="2" class="fw-semibold">Name</td>
                        <td>{{ $employee->name }}</td>
                        <td rowspan="14" class="align-top">
                            {{ $employee->particulars_remarks ?: 'Nil' }}
                        </td>
                    </tr>
                    <tr>
                        <td class="text-center">2</td>
                        <td colspan="2" class="fw-semibold">PEN (Permanent Employee Number)</td>
                        <td>{{ $employee->pen }}</td>
                    </tr>
                    <tr>
                        <td class="text-center">3</td>
                        <td colspan="2" class="fw-semibold">Designation</td>
                        <td>{{ $employee->designation }}</td>
                    </tr>
                    <tr>
                        <td class="text-center">4</td>
                        <td colspan="2" class="fw-semibold">Rank Number (if any)</td>
                        <td>{{ $employee->rank_number ?: '—' }}</td>
                    </tr>
                    <tr>
                        <td class="text-center">5</td>
                        <td colspan="2" class="fw-semibold">Present Station / Office</td>
                        <td>{{ $employee->station_office }}</td>
                    </tr>
                    <tr>
                        <td class="text-center">6</td>
                        <td colspan="2" class="fw-semibold">District</td>
                        <td>{{ $employee->district }}</td>
                    </tr>
                    <tr>
                        <td class="text-center">7</td>
                        <td colspan="2" class="fw-semibold">Region</td>
                        <td>{{ $employee->region }}</td>
                    </tr>
                    <tr>
                        <td class="text-center">8</td>
                        <td colspan="2" class="fw-semibold">Executive / Non-Executive</td>
                        <td>{{ $employee->executive_status }}</td>
                    </tr>
                    <tr>
                        <td class="text-center">9</td>
                        <td colspan="2" class="fw-semibold">Date of Entry in Service</td>
                        <td>{{ $employee->date_of_entry?->format('d-m-Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-center">10</td>
                        <td colspan="2" class="fw-semibold">Date of Birth</td>
                        <td>{{ $employee->date_of_birth?->format('d-m-Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-center">11</td>
                        <td colspan="2" class="fw-semibold">Date of Retirement</td>
                        <td>{{ $employee->date_of_retirement?->format('d-m-Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-center">12</td>
                        <td rowspan="2" class="fw-semibold align-middle">Educational Qualifications</td>
                        <td class="fw-semibold">Academic</td>
                        <td>{{ $employee->academic_qualification }}</td>
                    </tr>
                    <tr>
                        <td class="text-center">13</td>
                        <td class="fw-semibold">Technical</td>
                        <td>{{ $employee->technical_qualification ?: '—' }}</td>
                    </tr>
                    <tr>
                        <td class="text-center">14</td>
                        <td colspan="2" class="fw-semibold">Home Address (with District)</td>
                        <td>{{ $employee->home_address }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Training Sections (Basic, IV. In-Service, V. IMG, VI. NCDC/NFSC, VII. Other) --}}
        @foreach (config('training_categories') as $section)
            @include('employees._training_show_table', [
                'section' => $section,
                'trainingsByCategory' => $trainingsByCategory,
            ])
        @endforeach

        {{-- Section VII: General Remarks --}}
        <div class="mt-3">
            <h2 class="h6 fw-bold text-uppercase mb-2">VII. General Remarks</h2>
            <table class="register-table">
                <tbody>
                    <tr>
                        <td style="min-height: 48px;">{{ $employee->general_remarks ?: 'Nil' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
