<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        $id = $this->route('department')?->id;

        return [
            'ma_khoa_phong' => ['nullable', 'string', 'max:50', Rule::unique('departments')->ignore($id)],
            'ten_khoa_phong' => ['required', 'string', 'max:255', Rule::unique('departments')->ignore($id)],
            'mo_ta' => ['nullable', 'string', 'max:255'],
        ];
    }
}
