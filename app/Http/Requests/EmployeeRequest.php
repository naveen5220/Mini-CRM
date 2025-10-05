<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeRequest extends FormRequest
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
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'company_id' => 'required|exists:companies,id',
            'email' => 'required|email|max:255|unique:employees,email,' . $this->route('employee'),
            'phone' => 'nullable|string|max:20',
            'screenshot' => 'nullable|image|mimes:jpg,png|max:2048',
            'document' => 'nullable|file|mimes:pdf|max:4096',
        ];
    }

    /**
     * Get custom error messages for validator.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'screenshot.max' => 'The screenshot must not be greater than 2MB.',
            'document.max' => 'The document must not be greater than 4MB.',
        ];
    }
}
