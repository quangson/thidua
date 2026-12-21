<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnnualRecord;
use App\Models\Department;
use App\Models\Employee;
use App\Services\EmulationEvaluator;
use Illuminate\Http\Request;

/**
 * Màn hình riêng: theo dõi các trường hợp SẮP đủ điều kiện và ĐÃ đủ điều kiện đề xuất
 * Bằng khen UBND và Bằng khen Thủ tướng Chính phủ (Chính phủ).
 * Chỉ tính đến năm hiện tại, không đưa ra tương lai.
 */
class AnnualRecordTrackingController extends Controller
{
    public function index(Request $request, EmulationEvaluator $evaluator)
    {
        $this->authorize('viewAny', AnnualRecord::class);

        $namNay = (int) $request->query('nam', now()->year);
        if ($namNay < 2000 || $namNay > 2100) {
            $namNay = now()->year;
        }
        $namTruoc = $namNay - 1;

        $tuKhoa = trim((string) $request->query('q'));
        $khoaPhong = $request->query('khoa_phong');
        $tab = $request->query('tab') === 'du' ? 'du' : 'sap';

        $apDungLoc = function ($query) use ($tuKhoa, $khoaPhong) {
            if ($tuKhoa !== '') {
                $query->whereHas('employee', function ($e) use ($tuKhoa) {
                    $e->where('ho_ten', 'like', "%{$tuKhoa}%")
                        ->orWhere('ma_nhan_vien', 'like', "%{$tuKhoa}%");
                });
            }

            if ($khoaPhong) {
                $query->whereHas('employee', fn ($e) => $e->where('khoa_phong', $khoaPhong));
            }

            return $query;
        };

        // --- 1. BẰNG KHEN UBND ---
        // XANH: năm hiện tại đã đủ điều kiện đề xuất Bằng khen UBND
        $daDuDieuKienQuery = $apDungLoc(
            AnnualRecord::with(['employee.annualRecords' => function ($q) use ($namTruoc) {
                $q->where('nam', $namTruoc);
            }])
                ->where('nam', $namNay)
                ->where('de_xuat_bang_khen', true)
        );
        $daDuDieuKien = $daDuDieuKienQuery->get()->sortBy(fn ($r) => $r->employee->ho_ten)->values();

        // ĐỎ: năm trước đã là Chiến sĩ thi đua, năm nay chưa (hoặc chưa nhập) đủ điều kiện
        $sapDatQuery = $apDungLoc(
            AnnualRecord::with(['employee.annualRecords' => function ($q) use ($namNay) {
                $q->where('nam', $namNay);
            }])
                ->where('nam', $namTruoc)
                ->where('chien_si_thi_dua', true)
        );
        $sapDatDanhHieu = $sapDatQuery->get()
            ->filter(function (AnnualRecord $record) use ($namNay) {
                $namNayRecord = $record->employee->annualRecords->firstWhere('nam', $namNay);

                return ! $namNayRecord || ! $namNayRecord->de_xuat_bang_khen;
            })
            ->sortBy(fn ($r) => $r->employee->ho_ten)
            ->values();

        // --- 2. BẰNG KHEN THỦ TƯỚNG CHÍNH PHỦ (CHÍNH PHỦ) ---
        // Điều kiện: Sau năm nhận Bằng khen UBND thành phố, trong vòng 5 năm tính đến hiện tại có từ 3 năm đạt CSTĐ.
        $empQuery = Employee::with(['annualRecords' => fn ($q) => $q->orderBy('nam')])
            ->whereHas('annualRecords', function ($q) use ($namNay) {
                $q->where('nam', '<=', $namNay)
                    ->where('nam', '>=', $namNay - 5)
                    ->where(fn ($sub) => $sub->where('bang_khen_bo_nganh_tinh', true)->orWhere('de_xuat_bang_khen', true));
            });

        if ($tuKhoa !== '') {
            $empQuery->where(function ($e) use ($tuKhoa) {
                $e->where('ho_ten', 'like', "%{$tuKhoa}%")
                    ->orWhere('ma_nhan_vien', 'like', "%{$tuKhoa}%");
            });
        }
        if ($khoaPhong) {
            $empQuery->where('khoa_phong', $khoaPhong);
        }

        $allCandidates = $empQuery->get();
        $sapDatTTCP = collect();
        $daDuDieuKienTTCP = collect();

        foreach ($allCandidates as $emp) {
            $status = $evaluator->getTtcpStatus($emp, $namNay);
            if (! $status) {
                continue;
            }

            $latestRecord = $emp->annualRecords->sortByDesc('nam')->first();
            $bkRecord = $emp->annualRecords->firstWhere('nam', $status['bk_ubnd_nam']);

            $item = (object) [
                'employee' => $emp,
                'record' => $latestRecord ?? $bkRecord,
                'bkRecord' => $bkRecord,
                'ttcp_status' => $status,
            ];

            if ($status['du_dieu_kien']) {
                $daDuDieuKienTTCP->push($item);
            } elseif ($status['sap_du_dieu_kien']) {
                $sapDatTTCP->push($item);
            }
        }

        $sapDatTTCP = $sapDatTTCP->sortBy(fn ($item) => $item->employee->ho_ten)->values();
        $daDuDieuKienTTCP = $daDuDieuKienTTCP->sortBy(fn ($item) => $item->employee->ho_ten)->values();
        $danhSachTTCP = $daDuDieuKienTTCP->concat($sapDatTTCP);

        $departments = Department::orderBy('ten_khoa_phong')->get();
        $cacNam = AnnualRecord::select('nam')->distinct()->orderByDesc('nam')->pluck('nam');
        if (! $cacNam->contains(now()->year)) {
            $cacNam->prepend(now()->year);
        }

        return view('admin.annual-records.tracking', compact(
            'daDuDieuKien', 'sapDatDanhHieu', 'daDuDieuKienTTCP', 'sapDatTTCP', 'danhSachTTCP',
            'namNay', 'namTruoc', 'departments', 'tab', 'tuKhoa', 'khoaPhong', 'cacNam'
        ));
    }
}
