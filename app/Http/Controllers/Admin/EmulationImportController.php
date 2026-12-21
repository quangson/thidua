<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\EmulationSheetImporter;
use App\Services\ExcelTemplateBuilder;
use Illuminate\Http\Request;

class EmulationImportController extends Controller
{
    /**
     * Nạp "FILE THEO DÕI THI ĐUA" dạng bảng ngang nhiều năm.
     */
    public function store(Request $request, EmulationSheetImporter $importer)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv,txt'],
        ]);

        $importer->import($request->file('file')->getRealPath());

        $status = "Đã nạp {$importer->importedRecordsCount()} bản ghi thi đua mới";

        if ($importer->updatedRecordsCount() > 0) {
            $status .= ", cập nhật {$importer->updatedRecordsCount()} bản ghi đã có";
        }

        if ($importer->importedEmployeesCount() > 0) {
            $status .= ", tạo mới {$importer->importedEmployeesCount()} hồ sơ nhân viên";
        }

        if ($importer->importedAccountsCount() > 0) {
            $status .= " kèm {$importer->importedAccountsCount()} tài khoản đăng nhập (mật khẩu mặc định Admin@123)";
        }

        $status .= '.';

        $errors = $importer->rowErrors();

        if (count($errors) > 0) {
            $chiTiet = collect($errors)->take(10)->implode(' | ');
            $status .= ' Có '.count($errors)." dòng bị bỏ qua: {$chiTiet}";
        }

        return back()->with('status', $status);
    }

    /** Tải file mẫu theo dõi thi đua (.xlsx) */
    public function template(ExcelTemplateBuilder $builder)
    {
        return response()
            ->download($builder->emulationTemplate(), 'MAU_FILE_THEO_DOI_THI_DUA.xlsx')
            ->deleteFileAfterSend();
    }
}
