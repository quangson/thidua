<?php

namespace App\Http\Requests;

use App\Models\AnnualRecord;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAnnualRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'lao_dong_tien_tien' => $this->boolean('lao_dong_tien_tien'),
            'giay_khen' => $this->boolean('giay_khen'),
            'chien_si_thi_dua' => $this->boolean('chien_si_thi_dua'),
            'giay_khen_khac' => $this->boolean('giay_khen_khac'),
            'bang_khen_bo_nganh_tinh' => $this->boolean('bang_khen_bo_nganh_tinh') || !empty($this->input('so_quyet_dinh_bk_ubnd')) || $this->hasFile('file_bk_ubnd'),
            'bang_khen_chinh_phu' => $this->boolean('bang_khen_chinh_phu') || !empty($this->input('so_quyet_dinh_bk_ttcp')) || $this->hasFile('file_bk_ttcp'),
            'so_sang_kien' => (int) $this->input('so_sang_kien', 0),
        ]);
    }

    public function rules(): array
    {
        $routeParam = $this->route('annual_record');
        $recordId = $routeParam instanceof AnnualRecord ? $routeParam->id : $routeParam;

        return [
            'employee_id' => ['required', 'exists:employees,id'],
            'nam' => [
                'required', 'integer', 'min:2000', 'max:2100',
                Rule::unique('annual_records')
                    ->where(fn ($q) => $q->where('employee_id', $this->employee_id))
                    ->ignore($recordId),
            ],
            'xep_loai' => ['required', Rule::in([
                'khong_hoan_thanh', 'hoan_thanh', 'hoan_thanh_tot', 'hoan_thanh_xuat_sac',
            ])],
            'so_quyet_dinh_xep_loai' => ['nullable', 'string', 'max:100'],
            'file_xep_loai' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,zip,rar', 'max:10240'],
            'xoa_file_xep_loai' => ['nullable', 'boolean'],

            'so_sang_kien' => ['nullable', 'integer', 'min:0'],
            'so_quyet_dinh_sang_kien' => ['nullable', 'string', 'max:100'],
            'file_sang_kien' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,zip,rar', 'max:10240'],
            'xoa_file_sang_kien' => ['nullable', 'boolean'],

            'lao_dong_tien_tien' => ['nullable', 'boolean'],
            'giay_khen' => ['nullable', 'boolean'],
            'chien_si_thi_dua' => ['nullable', 'boolean'],
            'so_quyet_dinh_thi_dua_co_so' => ['nullable', 'string', 'max:100'],
            'file_thi_dua_co_so' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,zip,rar', 'max:10240'],
            'xoa_file_thi_dua_co_so' => ['nullable', 'boolean'],

            'so_quyet_dinh_ldtt' => ['nullable', 'string', 'max:100'],
            'file_ldtt' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,zip,rar', 'max:10240'],
            'xoa_file_ldtt' => ['nullable', 'boolean'],

            'so_quyet_dinh_cstd' => ['nullable', 'string', 'max:100'],
            'file_cstd' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,zip,rar', 'max:10240'],
            'xoa_file_cstd' => ['nullable', 'boolean'],

            'giay_khen_khac' => ['boolean'],

            'bang_khen_bo_nganh_tinh' => ['boolean'],
            'so_quyet_dinh_bk_ubnd' => ['nullable', 'string', 'max:100'],
            'file_bk_ubnd' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,zip,rar', 'max:10240'],
            'xoa_file_bk_ubnd' => ['nullable', 'boolean'],

            'bang_khen_chinh_phu' => ['boolean'],
            'so_quyet_dinh_bk_ttcp' => ['nullable', 'string', 'max:100'],
            'file_bk_ttcp' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,zip,rar', 'max:10240'],
            'xoa_file_bk_ttcp' => ['nullable', 'boolean'],

            'so_quyet_dinh' => ['nullable', 'string', 'max:100'],
            'file_dinh_kem' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,zip,rar', 'max:10240'],
            'xoa_file_dinh_kem' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nam.unique' => 'Nhân viên này đã có dữ liệu thi đua cho năm đã chọn.',
        ];
    }
}
