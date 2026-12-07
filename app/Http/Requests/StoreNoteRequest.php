<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'description' => 'required|min:3|max:5000',
            'state' => 'required|in:pending,completed',
        ];
    }

    public function messages(): array
    {
        return [
            'description.required' => 'Please enter a note.',
            'description.min' => 'The note must contain at least 3 characters.',
            'description.max' => 'The note cannot exceed 5000 characters.',
            'state.required' => 'Please select a status.',
            'state.in' => 'Invalid note status.',
        ];
    }
}
