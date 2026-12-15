@php
    $category = $section['key'];
    $columns = $section['columns'];
    $hasSubHeaders = collect($columns)->contains(fn ($col) => isset($col['group']));

    $leafColumns = [];
    foreach ($columns as $col) {
        if (isset($col['group'])) {
            foreach ($col['children'] as $child) {
                $leafColumns[] = $child;
            }
        } else {
            $leafColumns[] = $col;
        }
    }

    $oldRows = old("trainings.{$category}");
    if (is_array($oldRows) && count($oldRows) > 0) {
        $rows = array_values($oldRows);
    } elseif (isset($trainingsByCategory) && $trainingsByCategory instanceof \Illuminate\Support\Collection) {
        $rows = $trainingsByCategory->get($category, collect())->values()->all();
    } elseif ($employee) {
        $rows = $employee->trainings->where('category', $category)->values()->all();
    } else {
        $rows = [];
    }

    if (count($rows) === 0) {
        $rows = [[]];
    }
@endphp

<div class="card shadow-sm mb-4 training-section" data-category="{{ $category }}">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">{{ $section['title'] }}</span>
        <button
            type="button"
            class="btn btn-sm btn-light add-row-btn"
            data-category="{{ $category }}"
            data-tbody="#{{ $section['tbody_id'] }}"
        >
            <i class="bi bi-plus-circle me-1"></i>Add Row
        </button>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="form-table mb-0">
                <thead>
                    <tr>
                        <th @if ($hasSubHeaders) rowspan="2" @endif style="width: 55px;">Sl. No.</th>
                        @foreach ($columns as $col)
                            @if (isset($col['group']))
                                <th colspan="{{ count($col['children']) }}">{{ $col['group'] }}</th>
                            @else
                                <th @if ($hasSubHeaders) rowspan="2" @endif style="min-width: {{ $col['width'] ?? '140px' }};">
                                    {{ $col['label'] }}
                                </th>
                            @endif
                        @endforeach
                        <th @if ($hasSubHeaders) rowspan="2" @endif style="width: 65px;">Action</th>
                    </tr>
                    @if ($hasSubHeaders)
                        <tr>
                            @foreach ($columns as $col)
                                @if (isset($col['group']))
                                    @foreach ($col['children'] as $child)
                                        <th style="min-width: {{ $child['width'] ?? '120px' }};">
                                            {{ $child['label'] }}
                                        </th>
                                    @endforeach
                                @endif
                            @endforeach
                        </tr>
                    @endif
                </thead>

                <tbody id="{{ $section['tbody_id'] }}" data-category="{{ $category }}">
                    @foreach ($rows as $index => $row)
                        <tr class="training-row">
                            <td class="text-center fw-semibold row-number">{{ $loop->iteration }}</td>

                            @foreach ($leafColumns as $col)
                                @php
                                    $field = $col['field'];
                                    $rawValue = is_array($row)
                                        ? ($row[$field] ?? '')
                                        : ($row->{$field} ?? '');

                                    if ($rawValue instanceof \DateTimeInterface) {
                                        $rawValue = $rawValue->format('Y-m-d');
                                    }

                                    $value = old("trainings.{$category}.{$index}.{$field}", $rawValue);
                                    $inputName = "trainings[{$category}][{$index}][{$field}]";
                                    $errorKey = "trainings.{$category}.{$index}.{$field}";
                                @endphp

                                <td>
                                    @if ($col['type'] === 'select')
                                        <select
                                            name="{{ $inputName }}"
                                            data-field="{{ $field }}"
                                            class="form-select form-select-sm @error($errorKey) is-invalid @enderror"
                                        >
                                            <option value="">-- Select --</option>
                                            @foreach ($col['options'] as $option)
                                                <option value="{{ $option }}" @selected((string) $value === (string) $option)>
                                                    {{ $option }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @elseif ($col['type'] === 'date')
                                        <input
                                            type="date"
                                            name="{{ $inputName }}"
                                            data-field="{{ $field }}"
                                            value="{{ $value }}"
                                            class="form-control form-control-sm @error($errorKey) is-invalid @enderror"
                                        >
                                    @elseif ($col['type'] === 'number')
                                        <input
                                            type="number"
                                            name="{{ $inputName }}"
                                            data-field="{{ $field }}"
                                            value="{{ $value }}"
                                            min="{{ $col['min'] ?? 0 }}"
                                            class="form-control form-control-sm @error($errorKey) is-invalid @enderror"
                                        >
                                    @else
                                        <input
                                            type="text"
                                            name="{{ $inputName }}"
                                            data-field="{{ $field }}"
                                            value="{{ $value }}"
                                            class="form-control form-control-sm @error($errorKey) is-invalid @enderror"
                                        >
                                    @endif

                                    @error($errorKey)
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </td>
                            @endforeach

                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-row-btn" title="Remove row">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
