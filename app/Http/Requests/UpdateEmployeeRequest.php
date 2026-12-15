<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends StoreEmployeeRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('employee')) ?? false;
    }

    protected function penUniqueRule()
    {
        return Rule::unique('employees', 'pen')->ignore($this->route('employee'));
    }
}
