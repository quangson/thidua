<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Imports\DepartmentsImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class DepartmentImportController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv,txt'],
        ]);

        $import = new DepartmentsImport();
        Excel::import($import, $request->file('file'));

        $status = "Đã import {$import->importedCount()} khoa/phòng mới.";

        if ($import->skippedDuplicatesCount() > 0) {
            $status .= " Bỏ qua {$import->skippedDuplicatesCount()} dòng trùng tên hoặc mã đã có sẵn.";
        }

        $errors = $import->rowErrors();

        if (count($errors) > 0) {
            $chiTiet = collect($errors)->take(10)->implode(' | ');
            $status .= ' Có '.count($errors)." dòng lỗi: {$chiTiet}";
        }

        return back()->with('status', $status);
    }

    public function template()
    {
        $rows = [
            ['ma_khoa_phong', 'ten_khoa_phong', 'mo_ta'],
            ['K01', 'Khoa Noi', ''],
            ['K02', 'Khoa Ngoai', 'Bao gom ngoai chan thuong'],
        ];

        $csv = implode("\n", array_map(fn ($row) => implode(',', $row), $rows));

        return response("\xEF\xBB\xBF".$csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="mau_import_khoa_phong.csv"',
        ]);
    }
}
