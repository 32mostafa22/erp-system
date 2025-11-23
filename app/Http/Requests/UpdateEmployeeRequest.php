<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $employeeId = $this->route('employee')?->getKey();

        return [
            'company_id' => ['sometimes', 'required', 'exists:companies,id'],
            'department_id' => ['sometimes', 'nullable', 'exists:departments,id'],
            'branch_id' => ['sometimes', 'nullable', 'exists:branches,id'],
            'user_id' => ['sometimes', 'nullable', 'exists:users,id'],
            'employee_number' => ['sometimes', 'nullable', 'string', 'max:50', Rule::unique('employees', 'employee_number')->ignore($employeeId)],
            'first_name' => ['sometimes', 'required', 'string', 'max:255'],
            'last_name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'nullable', 'email', 'max:255', Rule::unique('employees', 'email')->ignore($employeeId)],
            'phone' => ['sometimes', 'nullable', 'string', 'max:50'],
            'position' => ['sometimes', 'nullable', 'string', 'max:255'],
            'employment_type' => ['sometimes', 'string', Rule::in(['full_time', 'part_time', 'contract', 'temporary', 'intern'])],
            'hired_at' => ['sometimes', 'nullable', 'date'],
            'terminated_at' => ['sometimes', 'nullable', 'date', 'after_or_equal:hired_at'],
            'salary' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'currency' => ['sometimes', 'nullable', 'string', 'size:3'],
            'metadata' => ['sometimes', 'nullable', 'array'],
        ];
    }
}
