<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CoordinatorProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->isCenterCoordinator();
    }

    public function rules(): array
    {
        return [
            'full_name'   => ['required', 'string', 'max:255'],
            'designation' => ['required', 'string', 'max:255'],
            'mobile'      => ['required', 'string', 'max:15', 'regex:/^[6-9]\d{9}$/'],
            'email'       => ['nullable', 'email', 'max:255'],
            'address'     => ['required', 'string', 'max:500'],
            'photograph'  => ['nullable', 'image', 'max:2048'], // 2MB max
            'other_info'  => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'mobile.regex'     => 'Mobile number must be a valid 10-digit Indian mobile number.',
            'photograph.image' => 'Profile photograph must be an image file.',
            'photograph.max'   => 'Profile photograph must not exceed 2MB.',
        ];
    }
}
