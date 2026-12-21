<?php

namespace App\Http\Controllers;

use App\Models\AnnualRecord;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;

class DepartmentOverviewController extends Controller
{
    /**
     * Màn hình "Xem toàn khoa":
     * - Quản lý / Admin: có thể chọn xem bất kỳ khoa/phòng nào hoặc khoa của chính mình.
     * - Nhân viên: xem được toàn thể cán bộ, viên chức và thành tích thi đua của khoa mình.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $departments = Department::orderBy('ten_khoa_phong')->get();

        // Xác định khoa được chọn
        $userDeptName = $user->employee?->khoa_phong;
        
        if ($user->isAdmin()) {
            $selectedKhoa = $request->query('khoa');
            if (! $selectedKhoa) {
                $selectedKhoa = $userDeptName ?: ($departments->first()?->ten_khoa_phong ?? '');
            }
        } else {
            // Nhân viên thường xem khoa của mình
            $selectedKhoa = $userDeptName ?: $request->query('khoa');
        }

        // Năm xét thi đua
        $nam = (int) $request->query('nam', now()->year);
        if ($nam < 2000 || $nam > 2100) {
            $nam = now()->year;
        }

        $cacNam = AnnualRecord::select('nam')->distinct()->orderByDesc('nam')->pluck('nam');
        if (! $cacNam->contains(now()->year)) {
            $cacNam->prepend(now()->year);
        }

        $tuKhoa = trim((string) $request->query('q'));

        // Danh sách nhân viên trong khoa
        $employeeQuery = Employee::query()->with([
            'user',
            'annualRecords' => function ($q) use ($nam) {
                $q->where('nam', $nam);
            },
        ]);

        if ($selectedKhoa) {
            $employeeQuery->where('khoa_phong', $selectedKhoa);
        } else {
            $employeeQuery->whereRaw('1 = 0');
        }

        if ($tuKhoa !== '') {
            $employeeQuery->where(function ($sub) use ($tuKhoa) {
                $sub->where('ho_ten', 'like', "%{$tuKhoa}%")
                    ->orWhere('ma_nhan_vien', 'like', "%{$tuKhoa}%")
                    ->orWhere('chuc_danh', 'like', "%{$tuKhoa}%")
                    ->orWhere('chuc_vu', 'like', "%{$tuKhoa}%");
            });
        }

        $employees = $employeeQuery->orderBy('ho_ten')->get();

        // Thống kê thi đua của khoa trong năm
        $tongNhanSu = $selectedKhoa ? Employee::where('khoa_phong', $selectedKhoa)->count() : 0;
        
        $recordsYear = $selectedKhoa ? AnnualRecord::whereHas('employee', fn ($e) => $e->where('khoa_phong', $selectedKhoa))
            ->where('nam', $nam)
            ->get() : collect();

        $cstdCount = $recordsYear->where('chien_si_thi_dua', true)->count();
        $ldttCount = $recordsYear->where('lao_dong_tien_tien', true)->count();
        $giayKhenCount = $recordsYear->where('giay_khen', true)->count();
        $sangKienCount = $recordsYear->sum('so_sang_kien');
        $deXuatUbndCount = $recordsYear->where('de_xuat_bang_khen', true)->count();
        $deXuatTtcpCount = $recordsYear->where('de_xuat_bkttcp', true)->count();

        // Tìm thông tin Department model nếu có
        $currentDept = $departments->firstWhere('ten_khoa_phong', $selectedKhoa);

        return view('department.overview', compact(
            'departments',
            'selectedKhoa',
            'currentDept',
            'employees',
            'nam',
            'cacNam',
            'tuKhoa',
            'tongNhanSu',
            'cstdCount',
            'ldttCount',
            'giayKhenCount',
            'sangKienCount',
            'deXuatUbndCount',
            'deXuatTtcpCount'
        ));
    }
}
