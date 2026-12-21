<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'ma_khoa_phong' => ['nullable', 'string', 'max:50', Rule::unique('departments')],
            'ten_khoa_phong' => ['required', 'string', 'max:255', Rule::unique('departments')],
            'mo_ta' => ['nullable', 'string', 'max:255'],
        ];
    }
}
