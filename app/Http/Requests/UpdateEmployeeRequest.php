<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends StoreEmployeeRequest
{
    protected function penUniqueRule()
    {
        return Rule::unique('employees', 'pen')->ignore($this->route('employee'));
    }
}
