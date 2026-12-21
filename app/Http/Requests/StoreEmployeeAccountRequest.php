<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEmployeeAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'cccd' => ['required', 'digits:12', Rule::unique('users', 'cccd')],
            'password' => ['nullable', 'string', 'min:6'], // để trống -> dùng mật khẩu mặc định Admin@123
            'role' => ['required', Rule::in(['admin', 'employee'])],
        ];
    }

    public function messages(): array
    {
        return [
            'cccd.digits' => 'Số CCCD phải gồm đúng 12 số.',
        ];
    }
}
