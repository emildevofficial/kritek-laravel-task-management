<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => [
                'required',
                Rule::in(['pending', 'in_progress', 'completed']),
            ],
            'priority' => [
                'required',
                Rule::in(['low', 'medium', 'high']),
            ],
            'due_date' => ['nullable', 'date_format:Y-m-d'],
        ];
    }
}
