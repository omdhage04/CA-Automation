<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('gstin') && $this->gstin !== null) {
            $this->merge(['gstin' => strtoupper(trim($this->gstin))]);
        }

        if ($this->has('pan') && $this->pan !== null) {
            $this->merge(['pan' => strtoupper(trim($this->pan))]);
        }

        if ($this->has('currency') && $this->currency !== null) {
            $this->merge(['currency' => strtoupper(trim($this->currency))]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:180'],
            'legal_business_name' => ['nullable', 'string', 'max:255'],
            'gstin' => ['nullable', 'string', 'size:15', 'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/'],
            'pan' => ['nullable', 'string', 'size:10', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/'],
            'address' => ['nullable', 'string', 'max:1000'],
            'state' => ['nullable', 'string', 'max:100'],
            'country' => ['required', 'string', 'max:100'],
            'financial_year' => ['required', 'string', 'max:20', 'regex:/^\d{4}-\d{4}$/'],
            'currency' => ['required', 'string', 'size:3'],
            'contact_email' => ['nullable', 'email', 'max:180'],
            'contact_number' => ['nullable', 'string', 'max:25'],
            'status' => ['nullable', 'in:active,inactive'],
        ];
    }

    public function messages(): array
    {
        return [
            'gstin.regex' => 'Enter a valid 15-character Indian GSTIN (e.g., 27AABCU9603R1ZM).',
            'pan.regex' => 'Enter a valid 10-character PAN (e.g., AABCU9603R).',
            'financial_year.regex' => 'Financial year must follow YYYY-YYYY format (e.g., 2026-2027).',
        ];
    }
}
