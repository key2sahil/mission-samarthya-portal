<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'course_id'  => ['required', 'exists:courses,id'],
            'batch_name' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date'   => ['required', 'date', 'after:start_date'],
        ];
    }

    public function messages(): array
    {
        return [
            'course_id.exists'        => 'Selected course does not exist.',
            'start_date.after_or_equal' => 'Start date must be today or a future date.',
            'end_date.after'          => 'End date must be after the start date.',
        ];
    }
}
