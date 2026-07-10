<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->isDistrictAdmin();
    }

    public function rules(): array
    {
        $userId = $this->route('user')?->id;

        if ($this->isMethod('POST')) {
            $role = $this->input('role');

            return [
                'name'      => ['required', 'string', 'max:255'],
                // Username is auto-derived from center_code for coordinators
                'username'  => $role === 'center_coordinator'
                    ? ['nullable', 'string', 'max:100']
                    : ['required', 'string', 'max:100', 'unique:users,username'],
                'email'     => ['nullable', 'email', 'max:255', 'unique:users,email'],
                'mobile'    => ['nullable', 'string', 'max:15', 'regex:/^[6-9]\d{9}$/'],
                'role'      => ['required', 'in:district_admin,center_coordinator'],
                'password'  => ['required', 'confirmed', 'min:8', 'max:64', 'regex:/^(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[@#!\$%&\*_\-\.])([a-zA-Z0-9@#!\$%&\*_\-\.]+)$/'],
                // Center is mandatory for coordinators
                'center_id' => $role === 'center_coordinator'
                    ? ['required', 'exists:centers,id']
                    : ['nullable', 'exists:centers,id'],
            ];
        }

        return [
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['nullable', 'email', 'max:255', "unique:users,email,{$userId}"],
            'mobile'    => ['nullable', 'string', 'max:15', 'regex:/^[6-9]\d{9}$/'],
            'center_id' => ['nullable', 'exists:centers,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'mobile.regex'      => 'Mobile number must be a valid 10-digit Indian mobile number.',
            'center_id.exists'  => 'Selected center does not exist.',
            'password.regex'     => 'Password must be 8–64 characters and contain: uppercase, lowercase, number, and one special character (@ # ! $ % & * _ - .).',
            'password.confirmed'  => 'The password confirmation does not match.',
            'username.unique'     => 'This username is already taken.',
        ];
    }
}
