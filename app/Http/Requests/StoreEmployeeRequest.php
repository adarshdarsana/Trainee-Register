<?php

namespace App\Http\Requests;

use App\Models\Employee;
use App\Models\EmployeeTraining;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Employee::class) ?? false;
    }

    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'pen' => ['required', 'string', 'max:255', $this->penUniqueRule()],
            'designation' => ['required', 'string', 'max:255'],
            'rank_number' => ['nullable', 'string', 'max:255'],
            'station_office' => ['required', 'string', 'max:255'],
            'district' => ['required', 'string', 'max:255'],
            'region' => ['required', 'string', 'max:255'],
            'executive_status' => ['required', Rule::in(['Executive', 'Non-Executive'])],
            'date_of_entry' => ['required', 'date'],
            'date_of_birth' => ['required', 'date'],
            'date_of_retirement' => ['required', 'date', 'after:date_of_birth'],
            'academic_qualification' => ['required', 'string', 'max:255'],
            'technical_qualification' => ['nullable', 'string', 'max:255'],
            'home_address' => ['required', 'string'],
            'particulars_remarks' => ['nullable', 'string'],
            'general_remarks' => ['nullable', 'string'],

            'trainings' => ['nullable', 'array'],
            'trainings.*' => ['nullable', 'array'],
            'trainings.*.*' => ['nullable', 'array'],
        ];

        $categories = config('training_categories', []);

        foreach (EmployeeTraining::CATEGORIES as $category) {
            $prefix = "trainings.{$category}.*";

            $rules["{$prefix}.course_name"] = ['nullable', 'string', 'max:255'];
            $rules["{$prefix}.batch_number"] = ['nullable', 'string', 'max:255'];
            $rules["{$prefix}.order_details"] = ['nullable', 'string', 'max:255'];
            $rules["{$prefix}.station"] = ['nullable', 'string', 'max:255'];
            $rules["{$prefix}.duration_text"] = ['nullable', 'string', 'max:255'];
            $rules["{$prefix}.duration_from"] = ['nullable', 'date'];
            $rules["{$prefix}.duration_to"] = ['nullable', 'date'];
            $rules["{$prefix}.training_centre"] = ['nullable', 'string', 'max:255'];
            $rules["{$prefix}.remarks"] = ['nullable', 'string'];
            $rules["{$prefix}.employee_signature"] = ['nullable', 'string', 'max:255'];
            $rules["{$prefix}.officer_signature"] = ['nullable', 'string', 'max:255'];

            $categoryConfig = $categories[$category] ?? [];
            $flatColumns = $this->flattenColumns($categoryConfig['columns'] ?? []);

            if (isset($flatColumns['stp_type']['options'])) {
                $rules["{$prefix}.stp_type"] = ['nullable', Rule::in($flatColumns['stp_type']['options'])];
            }

            if (isset($flatColumns['station_attachment'])) {
                $rules["{$prefix}.station_attachment"] = ['nullable', 'string', 'max:255'];
            }

            if (isset($flatColumns['conducted_by'])) {
                $options = $flatColumns['conducted_by']['options'] ?? null;
                $rules["{$prefix}.conducted_by"] = $options
                    ? ['nullable', Rule::in($options)]
                    : ['nullable', 'string', 'max:255'];
            }

            if (isset($flatColumns['result']['options'])) {
                $rules["{$prefix}.result"] = ['nullable', Rule::in($flatColumns['result']['options'])];
            } else {
                $rules["{$prefix}.result"] = ['prohibited'];
            }

            if (isset($flatColumns['theory_attempts'])) {
                $rules["{$prefix}.theory_attempts"] = ['nullable', 'integer', 'min:0'];
            }

            if (isset($flatColumns['practical_attempts'])) {
                $rules["{$prefix}.practical_attempts"] = ['nullable', 'integer', 'min:0'];
            }

            if (isset($flatColumns['result_order_details'])) {
                $rules["{$prefix}.result_order_details"] = ['nullable', 'string', 'max:255'];
            }
        }

        return $rules;
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $trainings = $this->input('trainings');
                if (! is_array($trainings)) {
                    return;
                }

                $unknownCategories = array_diff(array_keys($trainings), EmployeeTraining::CATEGORIES);
                if ($unknownCategories !== []) {
                    $validator->errors()->add(
                        'trainings',
                        'Unknown training category: ' . implode(', ', $unknownCategories)
                    );
                }
            },
        ];
    }

    protected function penUniqueRule()
    {
        return Rule::unique('employees', 'pen');
    }

    /**
     * Flatten single and grouped columns into a field-keyed map.
     */
    private function flattenColumns(array $columns): array
    {
        $flat = [];
        foreach ($columns as $col) {
            if (isset($col['group'])) {
                foreach ($col['children'] as $child) {
                    $flat[$child['field']] = $child;
                }
            } else {
                $flat[$col['field']] = $col;
            }
        }

        return $flat;
    }
}
