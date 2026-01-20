<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'business_name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'in:business,individual'],
            'type' => ['required', 'in:client,lead'],
            'initial_address' => ['nullable', 'string'],
            'initial_pain_point' => ['nullable', 'string'],
            'interaction_date' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Customer name is required',
            'category.required' => 'Please select a category',
            'category.in' => 'Category must be either business or individual',
            'type.required' => 'Please select whether this is a client or lead',
            'type.in' => 'Type must be either client or lead',
            'email.email' => 'Please provide a valid email address',
        ];
    }
}
