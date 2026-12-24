<?php

namespace App\Services;

use App\Enums\XepLoai;
use App\Models\AnnualRecord;
use App\Models\EmulationLog;
use App\Notifications\EmulationStatusNotification;
use Illuminate\Support\Facades\Auth;

/**
 * Toàn bộ "công thức" tính danh hiệu thi đua nằm ở đây, tách biệt khỏi Controller/Model
 * để dễ kiểm thử (unit test) và dễ chỉnh sửa khi quy định thay đổi.
 *
 * Ngoài tính danh hiệu, còn tự sinh "ghi chú" (cần thêm gì để đạt danh hiệu, hoặc đã
 * đủ điều kiện đề xuất Bằng khen) và gửi thông báo trong hệ thống cho nhân viên khi
 * ghi chú đó thay đổi.
 *
 * LƯU Ý QUAN TRỌNG: đề xuất Bằng khen UBND chỉ tính giữa NĂM HIỆN TẠI THỰC TẾ (theo
 * ngày hôm nay trên máy chủ) và năm liền trước đó — không tự động ghép các cặp năm cũ
 * trong dữ liệu quá khứ. Ví dụ nếu hôm nay là năm 2026: chỉ cặp (2025, 2026) được xét,
 * không xét lại cặp (2024, 2025) dù cả 2 năm đó có đủ điều kiện trong quá khứ.
 */
class EmulationEvaluator
{
    public function evaluate(AnnualRecord $record): AnnualRecord
    {
        $truoc = $this->snapshot($record);
        $ghiChuTruoc = $record->ghi_chu;

        // Boolean casts cho các danh hiệu
        $record->lao_dong_tien_tien = (bool) $record->lao_dong_tien_tien;
        $record->chien_si_thi_dua = (bool) $record->chien_si_thi_dua;
        $record->giay_khen = (bool) $record->giay_khen || (bool) $record->giay_khen_khac;

        // Đồng bộ quyết định thi đua cơ sở (dùng chung cho LĐTT, Giấy khen, CSTĐ)
        if (!empty($record->so_quyet_dinh_thi_dua_co_so)) {
            if ($record->lao_dong_tien_tien && empty($record->so_quyet_dinh_ldtt)) {
                $record->so_quyet_dinh_ldtt = $record->so_quyet_dinh_thi_dua_co_so;
            }
            if ($record->chien_si_thi_dua && empty($record->so_quyet_dinh_cstd)) {
                $record->so_quyet_dinh_cstd = $record->so_quyet_dinh_thi_dua_co_so;
            }
        }
        if (!empty($record->file_thi_dua_co_so)) {
            if ($record->lao_dong_tien_tien && empty($record->file_ldtt)) {
                $record->file_ldtt = $record->file_thi_dua_co_so;
            }
            if ($record->chien_si_thi_dua && empty($record->file_cstd)) {
                $record->file_cstd = $record->file_thi_dua_co_so;
            }
        }

        // Nếu không đạt danh hiệu thì dọn sạch số quyết định và file tương ứng
        if (!$record->lao_dong_tien_tien) {
            $record->so_quyet_dinh_ldtt = null;
            $record->file_ldtt = null;
        }
        if (!$record->chien_si_thi_dua) {
            $record->so_quyet_dinh_cstd = null;
            $record->file_cstd = null;
        }

        // Nếu có số quyết định sáng kiến nhưng số lượng sáng kiến = 0 thì gán tối thiểu 1
        if ((!empty($record->so_quyet_dinh_sang_kien) || !empty($record->file_sang_kien)) && $record->so_sang_kien <= 0) {
            $record->so_sang_kien = 1;
        }

        // Bằng khen UBND & Bằng khen TTCP
        $record->bang_khen_bo_nganh_tinh = (bool) $record->bang_khen_bo_nganh_tinh;
        $record->bang_khen_chinh_phu = (bool) $record->bang_khen_chinh_phu;

        if (! $record->bang_khen_bo_nganh_tinh) {
            $record->so_quyet_dinh_bk_ubnd = null;
            $record->file_bk_ubnd = null;
        }

        if (! $record->bang_khen_chinh_phu) {
            $record->so_quyet_dinh_bk_ttcp = null;
            $record->file_bk_ttcp = null;
        }

        // saveQuietly() để không kích hoạt lại Observer -> tránh đệ quy vô hạn
        $record->saveQuietly();

        $this->checkBangKhenUBND($record);
        $this->checkBangKhenTTCP($record);

        $fresh = $record->fresh();
        $ghiChuMoi = $this->buildGuidanceMessage($fresh);

        if ($ghiChuMoi !== $ghiChuTruoc) {
            $fresh->ghi_chu = $ghiChuMoi;
            $fresh->saveQuietly();
            $this->notifyEmployee($fresh, $ghiChuMoi);
        }

        $this->logIfChanged($record, $truoc);

        // Kết quả năm nay có thể ảnh hưởng điều kiện "2 năm liền kề" của năm kế tiếp (nếu đã tồn tại)
        if ($next = $record->nextYear()) {
            $this->evaluateBangKhenOnly($next);
        }

        return $record->fresh();
    }

    /**
     * Đề xuất Bằng khen UBND CHỈ được tính giữa NĂM HIỆN TẠI THỰC TẾ (theo ngày hôm nay)
     * và năm liền trước đó — không tự động ghép các cặp năm cũ trong quá khứ (ví dụ 2024-2025
     * khi năm thực tế đã là 2026). Nếu record không phải đúng năm hiện tại, luôn coi là false.
     */
    private function checkBangKhenUBND(AnnualRecord $record): void
    {
        $truoc = $record->de_xuat_bang_khen;

        if ((int) $record->nam !== now()->year) {
            $record->de_xuat_bang_khen = false;
        } else {
            $prev = $record->previousYear();

            if (! $prev) {
                $record->de_xuat_bang_khen = false;
            } else {
                $haiNamXuatSac = $record->xep_loai === XepLoai::HoanThanhXuatSac
                    && $prev->xep_loai === XepLoai::HoanThanhXuatSac;

                $haiNamChienSiThiDua = $record->chien_si_thi_dua && $prev->chien_si_thi_dua;

                $record->de_xuat_bang_khen = $haiNamXuatSac || $haiNamChienSiThiDua;
            }
        }

        if ($truoc !== $record->de_xuat_bang_khen) {
            $record->saveQuietly();
        }
    }

    /**
     * Đề xuất Bằng khen Thủ tướng Chính phủ:
     * Điều kiện: Có năm nhận Bằng khen UBND thành phố (trong vòng 5 năm trước năm nay)
     * và trong 5 năm sau năm nhận đó có ít nhất 3 năm đạt Chiến sĩ thi đua.
     * Chưa từng nhận Bằng khen Chính phủ sau năm nhận Bằng khen UBND đó.
     */
    /**
     * Đề xuất Bằng khen Thủ tướng Chính phủ CHỈ TÍNH CHO NĂM HIỆN TẠI THỰC TẾ (now()->year).
     * Các năm cũ trong quá khứ không bật cờ đề xuất vì đề xuất là công tác khen thưởng của năm hiện tại.
     *
     * Điều kiện: Có năm nhận Bằng khen UBND thành phố (trong vòng 5 năm trước: namNay - 5 <= namBk < namNay).
     * Trong 5 năm tiếp theo sau đó tính đến năm hiện tại, đã tích luỹ được từ 3 năm CSTĐ trở lên
     * (kể cả năm hiện tại không đạt CSTĐ thì đã có đủ 3 năm CSTĐ ở các năm trước vẫn được đề xuất năm nay).
     */
    private function checkBangKhenTTCP(AnnualRecord $record): void
    {
        $truoc = $record->de_xuat_bkttcp;

        if ((int) $record->nam !== now()->year) {
            $record->de_xuat_bkttcp = false;
        } else {
            $employee = $record->relationLoaded('employee') ? $record->employee : $record->employee()->first();
            $status = $this->getTtcpStatus($employee, (int) $record->nam);
            $record->de_xuat_bkttcp = (bool) ($status && $status['du_dieu_kien']);
        }

        if ($truoc !== $record->de_xuat_bkttcp) {
            $record->saveQuietly();
        }
    }

    /**
     * Kiểm tra trạng thái Bằng khen Thủ tướng Chính phủ của nhân viên tính đến năm xét.
     * Chỉ tính đến năm xét hiện tại, tuyệt đối không suy đoán hoặc đưa năm tương lai vào.
     */
    public function getTtcpStatus(?\App\Models\Employee $employee, int $namXet): ?array
    {
        if (! $employee) {
            return null;
        }

        $records = $employee->annualRecords()->orderBy('nam')->get();

        // Tìm tất cả các năm nhận Bằng khen UBND thành phố trước năm xét ($namBk < $namXet)
        // và trong vòng 5 năm ($namXet - $namBk <= 5).
        // Nếu nhân viên từng nhận nhiều BK UBND (ví dụ năm 2021 và năm 2023), phải xét tất cả
        // các mốc hợp lệ (chưa nhận BK Chính phủ sau mốc đó) để không làm mất tiến độ tích luỹ
        // CSTĐ từ mốc BK UBND trước đó.
        $bkRecords = $records->filter(function ($r) use ($namXet) {
            return $r->nam < $namXet
                && ($r->bang_khen_bo_nganh_tinh || $r->de_xuat_bang_khen)
                && ($namXet - $r->nam <= 5);
        });

        if ($bkRecords->isEmpty()) {
            return null;
        }

        $bestStatus = null;

        foreach ($bkRecords as $bkRecord) {
            $namBk = (int) $bkRecord->nam;

            // Đã nhận Bằng khen Chính phủ sau $namBk và <= $namXet chưa?
            $daNhanBkcp = $records->contains(function ($r) use ($namBk, $namXet) {
                return $r->nam > $namBk && $r->nam <= $namXet && $r->bang_khen_chinh_phu;
            });

            if ($daNhanBkcp) {
                continue;
            }

            // Tính đến năm xét ($namXet), lấy tất cả các năm thực tế đã đạt CSTĐ sau $namBk
            $cstdRecords = $records->filter(function ($r) use ($namBk, $namXet) {
                return $r->nam > $namBk && $r->nam <= $namXet && $r->chien_si_thi_dua;
            });

            $cacNamCstd = $cstdRecords->pluck('nam')->values()->all();
            $soNamCstd = count($cacNamCstd);

            $duDieuKien = ($soNamCstd >= 3);
            $sapDuDieuKien = (! $duDieuKien && $soNamCstd === 2);

            $candidate = [
                'bk_ubnd_nam' => $namBk,
                'so_nam_sau_bk' => $namXet - $namBk,
                'cac_nam_cstd' => $cacNamCstd,
                'so_nam_cstd' => $soNamCstd,
                'du_dieu_kien' => $duDieuKien,
                'sap_du_dieu_kien' => $sapDuDieuKien,
            ];

            if ($bestStatus === null) {
                $bestStatus = $candidate;
                continue;
            }

            $candidateRank = $candidate['du_dieu_kien'] ? 2 : ($candidate['sap_du_dieu_kien'] ? 1 : 0);
            $bestRank = $bestStatus['du_dieu_kien'] ? 2 : ($bestStatus['sap_du_dieu_kien'] ? 1 : 0);

            if ($candidateRank > $bestRank
                || ($candidateRank === $bestRank && $candidate['so_nam_cstd'] > $bestStatus['so_nam_cstd'])
                || ($candidateRank === 0 && $bestRank === 0 && $candidate['so_nam_cstd'] === $bestStatus['so_nam_cstd'] && $candidate['bk_ubnd_nam'] > $bestStatus['bk_ubnd_nam'])) {
                $bestStatus = $candidate;
            }
        }

        return $bestStatus;
    }

    /**
     * Dùng khi năm hiện tại thay đổi và cần tính lại riêng cờ "đề xuất bằng khen" của năm sau,
     * mà không chạy lại toàn bộ công thức lao_dong_tien_tien/giay_khen/chien_si_thi_dua của năm đó.
     * Sau khi tính lại, cũng cập nhật và gửi thông báo ghi chú cho năm sau nếu có thay đổi.
     */
    private function evaluateBangKhenOnly(AnnualRecord $record): void
    {
        $ghiChuTruoc = $record->ghi_chu;

        $this->checkBangKhenUBND($record);
        $this->checkBangKhenTTCP($record);

        $fresh = $record->fresh();
        $ghiChuMoi = $this->buildGuidanceMessage($fresh);

        if ($ghiChuMoi !== $ghiChuTruoc) {
            $fresh->ghi_chu = $ghiChuMoi;
            $fresh->saveQuietly();
            $this->notifyEmployee($fresh, $ghiChuMoi);
        }
    }

    /**
     * Sinh lời nhắc: cần thêm nội dung gì để đạt từng danh hiệu, và cảnh báo cho năm hiện tại
     * thực tế (theo ngày hôm nay) nếu năm liền trước đó đã đạt 1 nửa điều kiện Bằng khen.
     *
     * Nếu đã đủ điều kiện đề xuất Bằng khen UBND (danh hiệu cao nhất trong hệ thống này),
     * CHỈ hiện đúng 1 câu đó — không kèm theo các gợi ý còn thiếu của danh hiệu thấp hơn
     * (Giấy khen, LĐTT...), vì nhắc thiếu danh hiệu thấp trong khi đã đạt danh hiệu cao hơn
     * là thừa và gây hiểu lầm. Tương tự với trường hợp sắp đủ điều kiện (còn thiếu đúng 1 năm).
     */
    private function buildGuidanceMessage(AnnualRecord $record): string
    {
        if ($record->de_xuat_bkttcp) {
            $employee = $record->relationLoaded('employee') ? $record->employee : $record->employee()->first();
            $status = $this->getTtcpStatus($employee, (int) $record->nam);
            if ($status && ! empty($status['cac_nam_cstd'])) {
                $strCstd = implode(', ', $status['cac_nam_cstd']);
                return "Đã đủ điều kiện đề xuất Bằng khen Thủ tướng Chính phủ năm {$record->nam} (sau Bằng khen UBND năm {$status['bk_ubnd_nam']}, đã có {$status['so_nam_cstd']} năm CSTĐ: {$strCstd}).";
            }

            return "Đã đủ điều kiện đề xuất Bằng khen Thủ tướng Chính phủ năm {$record->nam}.";
        }

        if ($record->de_xuat_bang_khen) {
            return "Đã đủ điều kiện đề xuất Bằng khen UBND năm {$record->nam}.";
        }

        // Cảnh báo sắp đủ điều kiện Bằng khen Thủ tướng Chính phủ (đã có 2/3 năm CSTĐ)
        $employee = $record->relationLoaded('employee') ? $record->employee : $record->employee()->first();
        if ($employee) {
            $ttcpStatus = $this->getTtcpStatus($employee, (int) $record->nam);
            if ($ttcpStatus && $ttcpStatus['sap_du_dieu_kien']) {
                $namBk = $ttcpStatus['bk_ubnd_nam'];
                $strNam = implode(', ', $ttcpStatus['cac_nam_cstd']);
                return "Đã nhận Bằng khen UBND năm {$namBk} và đạt 2/3 năm CSTĐ ({$strNam}). Cần thêm 1 năm CSTĐ nữa để đủ điều kiện đề xuất Bằng khen Thủ tướng Chính phủ.";
            }
        }

        // Đây là năm liền trước năm hiện tại thực tế, và đã đạt Chiến sĩ thi đua (dù qua
        // xuất sắc hay qua sáng kiến) -> chỉ còn thiếu đúng năm hiện tại cũng đạt xuất sắc
        // hoặc CSTĐ là đủ điều kiện Bằng khen UBND. Nêu rõ đã đạt gì + cần thêm gì cho năm sau,
        // và không kèm các gợi ý cấp thấp hơn (LĐTT, Giấy khen) để đỡ rối.
        if ((int) $record->nam === now()->year - 1 && $record->chien_si_thi_dua) {
            $namSau = now()->year;

            $datDuoc = $record->xep_loai === XepLoai::HoanThanhXuatSac
                ? 'đạt xuất sắc và CSTĐ'
                : 'đạt CSTĐ';

            return "Năm {$record->nam} {$datDuoc}. Bạn cần thêm xuất sắc hoặc CSTĐ năm {$namSau} "
                .'để được Bằng khen UBND.';
        }

        // Chưa có Giấy khen và chưa có CSTĐ -> để trống, kể cả khi đã có Lao động tiên tiến
        // một mình (trường hợp phổ biến nhất, không cần nhắc thêm gì gây rối danh sách).
        if (! $record->giay_khen && ! $record->chien_si_thi_dua) {
            return '';
        }

        // Tới đây chắc chắn đã đạt CSTĐ (giay_khen=true kéo theo chien_si_thi_dua=true,
        // nên điều kiện ở trên lọc hết mọi trường hợp chưa có CSTĐ).
        $goiY = [];

        if (! $record->lao_dong_tien_tien) {
            $goiY[] = "Cần đạt xếp loại Hoàn thành tốt trở lên trong năm {$record->nam} để có Lao động tiên tiến.";
        }

        if (! $record->giay_khen) {
            $goiY[] = "Cần đạt xếp loại Hoàn thành xuất sắc trong năm {$record->nam} để có Giấy khen "
                .'(hoặc chờ admin ghi nhận trường hợp đặc biệt).';
        }

        return implode(' ', $goiY);
    }

    private function notifyEmployee(AnnualRecord $record, string $message): void
    {
        if ($message === '') {
            return;
        }

        $employee = $record->employee;

        if ($employee && $employee->user) {
            $employee->user->notify(new EmulationStatusNotification($record->nam, $message));
        }
    }

    private function snapshot(AnnualRecord $record): array
    {
        return $record->only([
            'lao_dong_tien_tien', 'giay_khen', 'chien_si_thi_dua', 'de_xuat_bang_khen', 'de_xuat_bkttcp',
        ]);
    }

    private function logIfChanged(AnnualRecord $record, array $truoc): void
    {
        $sau = $this->snapshot($record->fresh());

        if ($truoc === $sau) {
            return;
        }

        EmulationLog::create([
            'annual_record_id' => $record->id,
            'truoc' => $truoc,
            'sau' => $sau,
            'changed_by' => Auth::id(),
        ]);
    }
}
