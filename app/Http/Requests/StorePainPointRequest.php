<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePainPointRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pain_point' => ['required', 'string'],
            'interaction_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'pain_point.required' => 'Pain point description is required',
            'interaction_date.required' => 'Interaction date is required',
            'interaction_date.date' => 'Please provide a valid date',
        ];
    }
}
