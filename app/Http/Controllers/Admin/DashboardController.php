<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnnualRecord;
use App\Models\Department;
use App\Models\Employee;
use App\Services\EmulationEvaluator;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request, EmulationEvaluator $evaluator)
    {
        $namNay = (int) $request->query('nam', now()->year);
        if ($namNay < 2000 || $namNay > 2100) {
            $namNay = now()->year;
        }
        $namTruoc = $namNay - 1;

        $khoaPhong = $request->query('khoa_phong');

        $departments = Department::orderBy('ten_khoa_phong')->get();
        $cacNam = AnnualRecord::select('nam')->distinct()->orderByDesc('nam')->pluck('nam');
        if (! $cacNam->contains(now()->year)) {
            $cacNam->prepend(now()->year);
        }

        // Query nhân sự
        $empQuery = Employee::query();
        if ($khoaPhong) {
            $empQuery->where('khoa_phong', $khoaPhong);
        }
        $tongNhanVien = $empQuery->count();
        $tongKhoaPhong = Department::count();

        // Hồ sơ thi đua năm được chọn
        $recordsYearQuery = AnnualRecord::where('nam', $namNay);
        if ($khoaPhong) {
            $recordsYearQuery->whereHas('employee', fn ($e) => $e->where('khoa_phong', $khoaPhong));
        }
        $recordsYear = $recordsYearQuery->with('employee')->get();

        $tongHoSoThiDuaNam = $recordsYear->count();
        $cstdNamCount = $recordsYear->where('chien_si_thi_dua', true)->count();
        $ldttNamCount = $recordsYear->where('lao_dong_tien_tien', true)->count();
        $giayKhenNamCount = $recordsYear->where('giay_khen', true)->count();
        $sangKienNamCount = $recordsYear->sum('so_sang_kien');
        $deXuatBkubndCount = $recordsYear->where('de_xuat_bang_khen', true)->count();

        // Đề xuất Bằng khen Thủ tướng Chính phủ
        $deXuatBkttcpCount = 0;
        $sapDuDieuKienTtcpCount = 0;
        $danhSachTieuBieu = collect();

        $candidatesQuery = Employee::with(['annualRecords' => fn ($q) => $q->orderBy('nam')])
            ->whereHas('annualRecords', function ($q) use ($namNay) {
                $q->where('nam', '<=', $namNay)
                    ->where('nam', '>=', $namNay - 5)
                    ->where(fn ($sub) => $sub->where('bang_khen_bo_nganh_tinh', true)->orWhere('de_xuat_bang_khen', true));
            });

        if ($khoaPhong) {
            $candidatesQuery->where('khoa_phong', $khoaPhong);
        }

        $allCandidates = $candidatesQuery->get();
        foreach ($allCandidates as $emp) {
            $st = $evaluator->getTtcpStatus($emp, $namNay);
            if ($st) {
                if ($st['du_dieu_kien']) {
                    $deXuatBkttcpCount++;
                    $danhSachTieuBieu->push([
                        'employee' => $emp,
                        'loai' => 'Bằng khen Thủ tướng',
                        'badge' => 'badge-success',
                        'chi_tiet' => 'Đã có ' . $st['so_nam_cstd'] . ' năm CSTĐ (Sau BK UBND ' . $st['bk_ubnd_nam'] . ')',
                        'du_dieu_kien' => true,
                    ]);
                } elseif ($st['sap_du_dieu_kien']) {
                    $sapDuDieuKienTtcpCount++;
                }
            }
        }

        // Thêm các trường hợp đề xuất BK UBND vào danh sách tiêu biểu
        $ubndDeXuatList = $recordsYear->where('de_xuat_bang_khen', true);
        foreach ($ubndDeXuatList as $rec) {
            $danhSachTieuBieu->push([
                'employee' => $rec->employee,
                'loai' => 'Bằng khen UBND TP',
                'badge' => 'badge-primary',
                'chi_tiet' => '2 năm liên tiếp (' . $namTruoc . ', ' . $namNay . ') đạt CSTĐ/Xuất sắc',
                'du_dieu_kien' => true,
            ]);
        }

        // Dữ liệu Biểu đồ 1: Xu hướng thi đua 5 năm gần nhất
        $namGanNhat = $cacNam->filter(fn ($y) => $y <= $namNay)->take(5)->sort()->values();
        $chartYears = [];
        $chartLdtt = [];
        $chartCstd = [];
        $chartGiayKhen = [];

        foreach ($namGanNhat as $y) {
            $chartYears[] = 'Năm ' . $y;
            $q = AnnualRecord::where('nam', $y);
            if ($khoaPhong) {
                $q->whereHas('employee', fn ($e) => $e->where('khoa_phong', $khoaPhong));
            }
            $yRecords = $q->get();
            $chartLdtt[] = $yRecords->where('lao_dong_tien_tien', true)->count();
            $chartCstd[] = $yRecords->where('chien_si_thi_dua', true)->count();
            $chartGiayKhen[] = $yRecords->where('giay_khen', true)->count();
        }

        // Dữ liệu Biểu đồ 2: Cơ cấu xếp loại chất lượng năm được chọn
        $xepLoaiCounts = [
            'hoan_thanh_xuat_sac' => 0,
            'hoan_thanh_tot' => 0,
            'hoan_thanh' => 0,
            'khong_hoan_thanh' => 0,
        ];
        foreach ($recordsYear as $r) {
            if ($r->xep_loai) {
                $val = is_object($r->xep_loai) ? $r->xep_loai->value : $r->xep_loai;
                if (isset($xepLoaiCounts[$val])) {
                    $xepLoaiCounts[$val]++;
                }
            }
        }

        // Dữ liệu Biểu đồ 3: Top khoa phòng có nhiều CSTĐ nhất năm nay
        $deptCstdCounts = [];
        foreach ($departments as $dept) {
            $c = AnnualRecord::where('nam', $namNay)
                ->where('chien_si_thi_dua', true)
                ->whereHas('employee', fn ($e) => $e->where('khoa_phong', $dept->ten_khoa_phong))
                ->count();
            if ($c > 0) {
                $deptCstdCounts[$dept->ten_khoa_phong] = $c;
            }
        }
        arsort($deptCstdCounts);
        $topDepts = array_slice($deptCstdCounts, 0, 7, true);

        return view('admin.dashboard.index', compact(
            'namNay',
            'namTruoc',
            'khoaPhong',
            'departments',
            'cacNam',
            'tongNhanVien',
            'tongKhoaPhong',
            'tongHoSoThiDuaNam',
            'cstdNamCount',
            'ldttNamCount',
            'giayKhenNamCount',
            'sangKienNamCount',
            'deXuatBkubndCount',
            'deXuatBkttcpCount',
            'sapDuDieuKienTtcpCount',
            'danhSachTieuBieu',
            'chartYears',
            'chartLdtt',
            'chartCstd',
            'chartGiayKhen',
            'xepLoaiCounts',
            'topDepts'
        ));
    }
}
