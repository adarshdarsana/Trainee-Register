@php
    $employee = $employee ?? null;
@endphp

{{-- Section I: Particulars of Employee --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-dark text-white fw-semibold">
        Section I: Particulars of the Employee (Items 1–14)
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-5">
                <label for="name" class="form-label">
                    1. Name <span class="required-star">*</span>
                </label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $employee?->name) }}"
                    class="form-control @error('name') is-invalid @enderror"
                    required
                >
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3">
                <label for="pen" class="form-label">
                    2. PEN (Permanent Employee No.) <span class="required-star">*</span>
                </label>
                <input
                    type="text"
                    id="pen"
                    name="pen"
                    value="{{ old('pen', $employee?->pen) }}"
                    class="form-control @error('pen') is-invalid @enderror"
                    required
                >
                @error('pen')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="designation" class="form-label">
                    3. Designation <span class="required-star">*</span>
                </label>
                <input
                    type="text"
                    id="designation"
                    name="designation"
                    value="{{ old('designation', $employee?->designation) }}"
                    class="form-control @error('designation') is-invalid @enderror"
                    required
                >
                @error('designation')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3">
                <label for="rank_number" class="form-label">
                    4. Rank Number (if any)
                </label>
                <input
                    type="text"
                    id="rank_number"
                    name="rank_number"
                    value="{{ old('rank_number', $employee?->rank_number) }}"
                    class="form-control @error('rank_number') is-invalid @enderror"
                >
                @error('rank_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-5">
                <label for="station_office" class="form-label">
                    5. Present Station / Office <span class="required-star">*</span>
                </label>
                <input
                    type="text"
                    id="station_office"
                    name="station_office"
                    value="{{ old('station_office', $employee?->station_office) }}"
                    class="form-control @error('station_office') is-invalid @enderror"
                    required
                >
                @error('station_office')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="district" class="form-label">
                    6. District <span class="required-star">*</span>
                </label>
                <input
                    type="text"
                    id="district"
                    name="district"
                    value="{{ old('district', $employee?->district) }}"
                    class="form-control @error('district') is-invalid @enderror"
                    required
                >
                @error('district')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="region" class="form-label">
                    7. Region <span class="required-star">*</span>
                </label>
                <input
                    type="text"
                    id="region"
                    name="region"
                    value="{{ old('region', $employee?->region) }}"
                    class="form-control @error('region') is-invalid @enderror"
                    required
                >
                @error('region')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="executive_status" class="form-label">
                    8. Executive / Non-Executive <span class="required-star">*</span>
                </label>
                <select
                    id="executive_status"
                    name="executive_status"
                    class="form-select @error('executive_status') is-invalid @enderror"
                    required
                >
                    <option value="">-- Select Status --</option>
                    <option value="Executive" @selected(old('executive_status', $employee?->executive_status) === 'Executive')>Executive</option>
                    <option value="Non-Executive" @selected(old('executive_status', $employee?->executive_status) === 'Non-Executive')>Non-Executive</option>
                </select>
                @error('executive_status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="date_of_entry" class="form-label">
                    9. Date of Entry in Service <span class="required-star">*</span>
                </label>
                <input
                    type="date"
                    id="date_of_entry"
                    name="date_of_entry"
                    value="{{ old('date_of_entry', $employee?->date_of_entry?->format('Y-m-d')) }}"
                    class="form-control @error('date_of_entry') is-invalid @enderror"
                    required
                >
                @error('date_of_entry')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="date_of_birth" class="form-label">
                    10. Date of Birth <span class="required-star">*</span>
                </label>
                <input
                    type="date"
                    id="date_of_birth"
                    name="date_of_birth"
                    value="{{ old('date_of_birth', $employee?->date_of_birth?->format('Y-m-d')) }}"
                    class="form-control @error('date_of_birth') is-invalid @enderror"
                    required
                >
                @error('date_of_birth')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="date_of_retirement" class="form-label">
                    11. Date of Retirement <span class="required-star">*</span>
                </label>
                <input
                    type="date"
                    id="date_of_retirement"
                    name="date_of_retirement"
                    value="{{ old('date_of_retirement', $employee?->date_of_retirement?->format('Y-m-d')) }}"
                    class="form-control @error('date_of_retirement') is-invalid @enderror"
                    required
                >
                @error('date_of_retirement')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="academic_qualification" class="form-label">
                    12. Academic Qualification <span class="required-star">*</span>
                </label>
                <input
                    type="text"
                    id="academic_qualification"
                    name="academic_qualification"
                    value="{{ old('academic_qualification', $employee?->academic_qualification) }}"
                    class="form-control @error('academic_qualification') is-invalid @enderror"
                    required
                >
                @error('academic_qualification')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="technical_qualification" class="form-label">
                    13. Technical Qualification
                </label>
                <input
                    type="text"
                    id="technical_qualification"
                    name="technical_qualification"
                    value="{{ old('technical_qualification', $employee?->technical_qualification) }}"
                    class="form-control @error('technical_qualification') is-invalid @enderror"
                >
                @error('technical_qualification')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="particulars_remarks" class="form-label">
                    Particulars Remarks
                </label>
                <textarea
                    id="particulars_remarks"
                    name="particulars_remarks"
                    rows="2"
                    class="form-control @error('particulars_remarks') is-invalid @enderror"
                >{{ old('particulars_remarks', $employee?->particulars_remarks) }}</textarea>
                @error('particulars_remarks')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="home_address" class="form-label">
                    14. Home Address (with District) <span class="required-star">*</span>
                </label>
                <textarea
                    id="home_address"
                    name="home_address"
                    rows="2"
                    class="form-control @error('home_address') is-invalid @enderror"
                    required
                >{{ old('home_address', $employee?->home_address) }}</textarea>
                @error('home_address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
</div>

{{-- Training sections (4b: Basic and In-Service; 4c adds IMG, NCDC/NFSC, Other) --}}
@php
    $trainingCategories = config('training_categories');
@endphp

@foreach (['basic', 'in_service'] as $categoryKey)
    @include('employees._training_section', [
        'section' => $trainingCategories[$categoryKey],
        'employee' => $employee,
    ])
@endforeach

{{-- Section VII: General Remarks --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-secondary text-white fw-semibold">
        Section VII: General Remarks
    </div>
    <div class="card-body">
        <label for="general_remarks" class="form-label">General Remarks</label>
        <textarea
            id="general_remarks"
            name="general_remarks"
            rows="3"
            class="form-control @error('general_remarks') is-invalid @enderror"
            placeholder="Any general remarks regarding training records..."
        >{{ old('general_remarks', $employee?->general_remarks) }}</textarea>
        @error('general_remarks')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
