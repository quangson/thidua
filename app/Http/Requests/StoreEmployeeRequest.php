<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            // --- Thông tin cá nhân ---
            'ma_nhan_vien' => ['required', 'string', 'max:50', Rule::unique('employees')],
            'ho_ten' => ['required', 'string', 'max:255'],
            'khoa_phong' => ['nullable', 'string', 'max:255'],
            'chuc_vu' => ['nullable', 'string', 'max:255'],
            'ngay_sinh' => ['nullable', 'date'],
            'doi_tuong' => ['nullable', 'string', 'max:255'],
            'vi_tri_viec_lam' => ['nullable', 'string', 'max:255'],
            'chuc_danh' => ['nullable', 'string', 'max:255'],
            'so_dien_thoai' => ['nullable', 'string', 'max:20'],
            'ghi_chu' => ['nullable', 'string', 'max:255'],
            'ngay_vao_lam' => ['nullable', 'date'],

            // --- Tài khoản đăng nhập, tạo cùng lúc với hồ sơ ---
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
