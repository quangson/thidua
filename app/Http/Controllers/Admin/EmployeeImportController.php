<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\EmployeeSheetImporter;
use App\Services\ExcelTemplateBuilder;
use Illuminate\Http\Request;

class EmployeeImportController extends Controller
{
    public function store(Request $request, EmployeeSheetImporter $importer)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv,txt'],
        ]);

        $importer->import($request->file('file')->getRealPath());

        $status = "Đã thêm {$importer->importedEmployeesCount()} nhân viên mới";

        if ($importer->importedAccountsCount() > 0) {
            $status .= ", cấp {$importer->importedAccountsCount()} tài khoản đăng nhập";
        }

        if ($importer->updatedEmployeesCount() > 0) {
            $status .= ", cập nhật {$importer->updatedEmployeesCount()} hồ sơ đã có";
        }

        if ($importer->createdDepartmentsCount() > 0) {
            $status .= ", tự thêm {$importer->createdDepartmentsCount()} khoa/phòng vào danh mục";
        }

        $status .= '.';

        if ($importer->skippedDuplicatesCount() > 0) {
            $status .= " Bỏ qua {$importer->skippedDuplicatesCount()} dòng trùng mã nhân viên đã có sẵn.";
        }

        $errors = $importer->rowErrors();

        if (count($errors) > 0) {
            $chiTiet = collect($errors)->take(10)->implode(' | ');
            $status .= ' Có '.count($errors)." dòng bị bỏ qua: {$chiTiet}";
        }

        return back()
            ->with('status', $status)
            ->with('import_generated_passwords', $importer->newAccounts());
    }

    /**
     * Tải file mẫu Excel (.xlsx) để tạo tài khoản nhân viên hàng loạt — mỗi thành
     * phần 1 cột riêng, kèm sheet "Hướng dẫn" giải thích từng cột và dòng ví dụ.
     */
    public function template(ExcelTemplateBuilder $builder)
    {
        return response()
            ->download($builder->employeeAccountTemplate(), 'MAU_TAO_TAI_KHOAN_NHAN_VIEN.xlsx')
            ->deleteFileAfterSend();
    }
}
