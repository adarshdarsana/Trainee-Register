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

    $rows = $trainingsByCategory->get($category, collect());
@endphp

@if (! empty($section['page_break_before']))
    <div class="page-break"></div>
@endif

<div class="mb-3">
    <h2 class="h6 fw-bold text-uppercase mb-2">{{ $section['title'] }}</h2>
    <div class="table-responsive">
        <table class="register-table">
            <thead>
                <tr>
                    <th @if ($hasSubHeaders) rowspan="2" @endif style="width: 40px;">Sl. No.</th>
                    @foreach ($columns as $col)
                        @if (isset($col['group']))
                            <th colspan="{{ count($col['children']) }}">{{ $col['group'] }}</th>
                        @else
                            <th @if ($hasSubHeaders) rowspan="2" @endif>{{ $col['label'] }}</th>
                        @endif
                    @endforeach
                </tr>
                @if ($hasSubHeaders)
                    <tr>
                        @foreach ($columns as $col)
                            @if (isset($col['group']))
                                @foreach ($col['children'] as $child)
                                    <th>{{ $child['label'] }}</th>
                                @endforeach
                            @endif
                        @endforeach
                    </tr>
                @endif
            </thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        @foreach ($leafColumns as $col)
                            @php
                                $field = $col['field'];
                                $val = $row->{$field};
                                if ($val instanceof \DateTimeInterface) {
                                    $val = $val->format('d-m-Y');
                                }
                            @endphp
                            <td @if ($col['type'] === 'number' || $col['type'] === 'date') class="text-center text-nowrap" @endif>
                                {{ ($val !== null && $val !== '') ? $val : '—' }}
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ 1 + count($leafColumns) }}" class="text-center fst-italic text-muted py-2">
                            Nil
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
