<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CenterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->isDistrictAdmin();
    }

    public function rules(): array
    {
        $centerId = $this->route('center')?->id;

        return [
            'center_name'   => ['required', 'string', 'max:255'],
            'center_code'   => ['required', 'string', 'max:50', "unique:centers,center_code,{$centerId}"],
            'building_name' => ['nullable', 'string', 'max:255'],
            'address'       => ['nullable', 'string', 'max:500'],
            'village'       => ['nullable', 'string', 'max:100'],
            'block'         => ['nullable', 'string', 'max:100'],
            'district'      => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'center_code.unique' => 'This center code is already in use.',
        ];
    }
}
