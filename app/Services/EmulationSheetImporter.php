<?php

namespace App\Services;

use App\Models\AnnualRecord;
use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

/**
 * Đọc "FILE THEO DÕI THI ĐUA" dạng bảng ngang nhiều năm và nạp vào hệ thống.
 * Hỗ trợ cả file mẫu 6 cột cũ và file mẫu mở rộng mới có số quyết định & sáng kiến.
 */
class EmulationSheetImporter
{
    private int $importedEmployees = 0;

    private int $importedAccounts = 0;

    private int $importedRecords = 0;

    private int $updatedRecords = 0;

    private array $rowErrors = [];

    /** @var array<string, string> CCCD => mật khẩu mặc định vừa cấp */
    private array $newAccounts = [];

    public function import(string $path): void
    {
        $spreadsheet = IOFactory::load($path);

        $allSheets = $spreadsheet->getAllSheets();
        $dedicatedSheets = [];
        foreach ($allSheets as $sheet) {
            $title = trim($sheet->getTitle());
            if (preg_match('/(thử|test|nháp|nhap|temp)/ui', $title)) {
                continue;
            }
            if (preg_match('/^20\d\d$/', $title)) {
                $dedicatedSheets[] = $sheet;
            }
        }

        // Nếu file có các sheet năm riêng biệt (như 2021, 2022, 2023, 2024, 2025...),
        // ưu tiên chỉ import các sheet này để dữ liệu đầy đủ và không bị sheet tổng hợp đè.
        $sheetsToProcess = !empty($dedicatedSheets) ? $dedicatedSheets : $allSheets;

        foreach ($sheetsToProcess as $sheet) {
            $title = trim($sheet->getTitle());
            if (preg_match('/(thử|test|nháp|nhap|temp)/ui', $title)) {
                continue;
            }

            $rows = $sheet->toArray(null, true, false, false);

            if (count($rows) < 2) {
                continue;
            }

            $this->importSheet($sheet->getTitle(), $rows);
        }
    }

    private function importSheet(string $sheetTitle, array $rows): void
    {
        // Xác định dòng header (có thể là dòng 0 hoặc dòng 1)
        $headerRowIdx = 1;
        if (isset($rows[0])) {
            foreach ($rows[0] as $cell) {
                $norm = $this->normalize($cell);
                if ($norm === 'dgxl' || str_contains($norm, 'xeploai')) {
                    $headerRowIdx = 0;
                    break;
                }
            }
        }

        $yearRow = ($headerRowIdx === 1) ? ($rows[0] ?? []) : [];
        $headerRow = $rows[$headerRowIdx] ?? [];
        $dataStartIdx = $headerRowIdx + 1;

        $blocks = $this->detectYearBlocks($yearRow, $headerRow, $sheetTitle, $dataStartIdx);

        if ($blocks === []) {
            return;
        }

        // Dò các cột thông tin nhân viên ở các cột trước khối năm đầu tiên
        $firstBlockStart = $blocks[0]['start'] ?? count($headerRow);

        $hoTenCol = 1;
        $cccdCol = 2; // mặc định nếu chỉ có STT, HỌ VÀ TÊN, CCCD
        $ngaySinhCol = null;
        $khoaPhongCol = null;

        for ($c = 0; $c < $firstBlockStart; $c++) {
            $h1 = $this->normalize($yearRow[$c] ?? '');
            $h2 = $this->normalize($headerRow[$c] ?? '');
            $combined = $h1.' '.$h2;

            if (str_contains($combined, 'cccd') || str_contains($combined, 'cmnd') || str_contains($combined, 'dinhdanh')) {
                $cccdCol = $c;
            } elseif (str_contains($combined, 'hoten') || str_contains($combined, 'hovaten') || str_contains($combined, 'ten')) {
                $hoTenCol = $c;
            } elseif (str_contains($combined, 'ngaysinh') || str_contains($combined, 'namsinh') || str_contains($combined, 'sinh')) {
                $ngaySinhCol = $c;
            } elseif (str_contains($combined, 'khoaphong') || str_contains($combined, 'khoa') || str_contains($combined, 'phong')) {
                $khoaPhongCol = $c;
            }
        }

        foreach (array_slice($rows, $dataStartIdx) as $index => $row) {
            $rowNumber = $index + $dataStartIdx + 1;
            $cccd = $this->cleanCccd($row[$cccdCol] ?? null);
            $hoTen = trim((string) ($row[$hoTenCol] ?? ''));

            if ($cccd === '' && $hoTen === '') {
                continue;
            }

            if ($cccd === '') {
                $this->rowErrors[] = "[{$sheetTitle}] Dòng {$rowNumber}: thiếu số CCCD nên không xác định được nhân viên.";
                continue;
            }

            if (! preg_match('/^\d{12}$/', $cccd)) {
                $this->rowErrors[] = "[{$sheetTitle}] Dòng {$rowNumber}: CCCD \"{$cccd}\" không đúng 12 số.";
                continue;
            }

            if ($hoTen === '') {
                $this->rowErrors[] = "[{$sheetTitle}] Dòng {$rowNumber}: thiếu họ tên.";
                continue;
            }

            $ngaySinhRaw = $ngaySinhCol !== null ? ($row[$ngaySinhCol] ?? null) : null;
            $khoaPhong = $khoaPhongCol !== null ? trim((string) ($row[$khoaPhongCol] ?? '')) : null;

            $employee = $this->resolveEmployee($cccd, $hoTen, $ngaySinhRaw, $khoaPhong);

            foreach ($blocks as $block) {
                $this->importYearBlock($employee, $block, $row);
            }
        }
    }

    /**
     * Tách số quyết định nếu có trong tiêu đề cột (ví dụ LĐTT (Quyết định số 549/QĐ-SYT...))
     */
    private function extractDecisionFromHeader(?string $header): ?string
    {
        if (! $header) {
            return null;
        }

        if (preg_match('/\((?:Quyết\s*định\s*(?:số)?\s*)?([^)]+)\)/ui', $header, $m)) {
            return trim($m[1]);
        }

        return null;
    }

    /**
     * Dò các khối năm trong dòng tiêu đề.
     *
     * @return array<int, array{nam: int, start: int, end: int, colMap: array, headerDecisions: array}>
     */
    private function detectYearBlocks(array $yearRow, array $headerRow, string $sheetTitle = '', int $dataStartIdx = 2): array
    {
        $blocks = [];

        $sheetYear = null;
        if (preg_match('/^\b(20\d\d)\b/', trim($sheetTitle), $m)) {
            $sheetYear = (int) $m[1];
        }

        foreach ($headerRow as $col => $header) {
            $norm = $this->normalize($header);
            if ($norm !== 'dgxl' && ! str_starts_with($norm, 'dgxl')) {
                continue;
            }

            // Năm của khối: nếu tên sheet là năm (ví dụ "2021", "2022") thì ưu tiên tên sheet,
            // ngược lại dò ở dòng 1 (yearRow) từ cột hiện tại giật lùi về trước.
            $currentYear = $sheetYear;
            if ($currentYear === null) {
                for ($c = $col; $c >= 0; $c--) {
                    $value = $yearRow[$c] ?? null;
                    if (preg_match('/\b(20\d\d)\b/', (string) $value, $matches)) {
                        $currentYear = (int) $matches[1];
                        break;
                    }
                }
            }

            if ($currentYear === null) {
                continue;
            }

            $blocks[] = ['nam' => $currentYear, 'start' => $col];
        }

        $totalCols = count($headerRow);
        $count = count($blocks);

        for ($i = 0; $i < $count; $i++) {
            $start = $blocks[$i]['start'];
            $end = isset($blocks[$i + 1]) ? $blocks[$i + 1]['start'] - 1 : $totalCols - 1;

            $colMap = [];
            $headerDecisions = [];

            for ($c = $start; $c <= $end; $c++) {
                $rawHeader = (string) ($headerRow[$c] ?? '');
                $h = $this->normalize($rawHeader);
                if ($h === '') {
                    continue;
                }

                $extractedQd = $this->extractDecisionFromHeader($rawHeader);

                if ($h === 'dgxl' || str_contains($h, 'xeploai')) {
                    if (str_contains($h, 'soqd') || str_contains($h, 'qd')) {
                        $colMap['so_quyet_dinh_xep_loai'] = $c;
                    } else {
                        $colMap['xep_loai'] = $c;
                    }
                } elseif (str_contains($h, 'qdxl') || str_contains($h, 'quyetdinhxeploai') || str_contains($h, 'soqdxl')) {
                    $colMap['so_quyet_dinh_xep_loai'] = $c;
                } elseif ($h === 'dtsk' || $h === 'sk' || str_contains($h, 'sangkien') || str_contains($h, 'soluongsk') || str_contains($h, 'sosangkien')) {
                    if (str_contains($h, 'soqd') || $h === 'qd' || str_contains($h, 'qdsk')) {
                        $colMap['so_quyet_dinh_sang_kien'] = $c;
                    } else {
                        $colMap['so_sang_kien'] = $c;
                    }
                } elseif ($h === 'qd' && isset($colMap['so_sang_kien']) && ! isset($colMap['so_quyet_dinh_sang_kien'])) {
                    $colMap['so_quyet_dinh_sang_kien'] = $c;
                } elseif (str_contains($h, 'qdsk') || str_contains($h, 'quyetdinhsangkien') || str_contains($h, 'soqdsk')) {
                    $colMap['so_quyet_dinh_sang_kien'] = $c;
                } elseif (str_contains($h, 'soqdldtt') || str_contains($h, 'qdldtt')) {
                    $colMap['so_quyet_dinh_ldtt'] = $c;
                } elseif (str_starts_with($h, 'ldtt') || str_contains($h, 'laodongtientien')) {
                    $colMap['lao_dong_tien_tien'] = $c;
                    if ($extractedQd) {
                        $headerDecisions['ldtt'] = $extractedQd;
                    }
                } elseif (str_contains($h, 'soqdgk') || str_contains($h, 'qdgk')) {
                    $colMap['so_quyet_dinh_gk'] = $c;
                } elseif (str_starts_with($h, 'gk') || str_contains($h, 'giaykhen')) {
                    $colMap['giay_khen'] = $c;
                    if ($extractedQd) {
                        $headerDecisions['gk'] = $extractedQd;
                    }
                } elseif (str_contains($h, 'soqdcstd') || str_contains($h, 'qdcstd')) {
                    $colMap['so_quyet_dinh_cstd'] = $c;
                } elseif (str_starts_with($h, 'cstd') || str_contains($h, 'chiensithidua')) {
                    $colMap['chien_si_thi_dua'] = $c;
                    if ($extractedQd) {
                        $headerDecisions['cstd'] = $extractedQd;
                    }
                } elseif (str_contains($h, 'thiduacoso') || str_contains($h, 'tdcs') || str_contains($h, 'qdthidua') || str_contains($h, 'soqdthiduacoso')) {
                    $colMap['so_quyet_dinh_thi_dua_co_so'] = $c;
                } elseif (str_contains($h, 'bkttcp') || str_contains($h, 'bkchinhphu') || str_contains($h, 'bkthutuong')) {
                    if (str_contains($h, 'soqd') || str_contains($h, 'qd')) {
                        $colMap['so_quyet_dinh_bk_ttcp'] = $c;
                    } else {
                        $colMap['bang_khen_chinh_phu'] = $c;
                        if ($extractedQd) {
                            $headerDecisions['bk_ttcp'] = $extractedQd;
                        }
                    }
                } elseif (str_contains($h, 'qdbkttcp') || str_contains($h, 'soqdbkttcp')) {
                    $colMap['so_quyet_dinh_bk_ttcp'] = $c;
                } elseif (str_contains($h, 'soqdbk') || str_contains($h, 'qdbk') || str_contains($h, 'soqdbkubnd')) {
                    $colMap['so_quyet_dinh_bk_ubnd'] = $c;
                } elseif (str_starts_with($h, 'bk') || str_contains($h, 'bkubnd') || str_contains($h, 'bkbonganh') || str_contains($h, 'bktinh')) {
                    $colMap['bang_khen_bo_nganh_tinh'] = $c;
                    if ($extractedQd) {
                        $headerDecisions['bk_ubnd'] = $extractedQd;
                    }
                }
            }

            // Trường hợp bảng 6 cột truyền thống
            if (! isset($colMap['so_sang_kien']) && isset($headerRow[$start + 1])) {
                $colMap['so_sang_kien'] = $start + 1;
            }
            if (! isset($colMap['lao_dong_tien_tien']) && isset($headerRow[$start + 2])) {
                $colMap['lao_dong_tien_tien'] = $start + 2;
            }
            if (! isset($colMap['giay_khen']) && isset($headerRow[$start + 3])) {
                $colMap['giay_khen'] = $start + 3;
            }
            if (! isset($colMap['chien_si_thi_dua']) && isset($headerRow[$start + 4])) {
                $colMap['chien_si_thi_dua'] = $start + 4;
            }
            if (! isset($colMap['bang_khen_bo_nganh_tinh']) && isset($headerRow[$start + 5])) {
                $colMap['bang_khen_bo_nganh_tinh'] = $start + 5;
            }

            $blocks[$i]['colMap'] = $colMap;
            $blocks[$i]['headerDecisions'] = $headerDecisions;
            $blocks[$i]['end'] = $end;
        }

        return $blocks;
    }

    private function importYearBlock(Employee $employee, array $block, array $row): void
    {
        $start = $block['start'];
        $colMap = $block['colMap'] ?? [];
        $headerDecisions = $block['headerDecisions'] ?? [];

        $xepLoaiRaw = isset($colMap['xep_loai']) ? ($row[$colMap['xep_loai']] ?? null) : ($row[$start] ?? null);
        $sangKienRaw = isset($colMap['so_sang_kien']) ? ($row[$colMap['so_sang_kien']] ?? null) : ($row[$start + 1] ?? null);
        $ldttRaw = isset($colMap['lao_dong_tien_tien']) ? ($row[$colMap['lao_dong_tien_tien']] ?? null) : null;
        $giayKhenRaw = isset($colMap['giay_khen']) ? ($row[$colMap['giay_khen']] ?? null) : ($row[$start + 3] ?? null);
        $cstdRaw = isset($colMap['chien_si_thi_dua']) ? ($row[$colMap['chien_si_thi_dua']] ?? null) : null;
        $bangKhenRaw = isset($colMap['bang_khen_bo_nganh_tinh']) ? ($row[$colMap['bang_khen_bo_nganh_tinh']] ?? null) : ($row[$start + 5] ?? null);
        $bkTtcpRaw = isset($colMap['bang_khen_chinh_phu']) ? ($row[$colMap['bang_khen_chinh_phu']] ?? null) : null;

        $soQdXepLoai = isset($colMap['so_quyet_dinh_xep_loai']) ? trim((string) ($row[$colMap['so_quyet_dinh_xep_loai']] ?? '')) : null;
        $soQdSangKien = isset($colMap['so_quyet_dinh_sang_kien']) ? trim((string) ($row[$colMap['so_quyet_dinh_sang_kien']] ?? '')) : null;
        $soQdThiDuaCoSo = isset($colMap['so_quyet_dinh_thi_dua_co_so']) ? trim((string) ($row[$colMap['so_quyet_dinh_thi_dua_co_so']] ?? '')) : null;
        $soQdLdttRow = isset($colMap['so_quyet_dinh_ldtt']) ? trim((string) ($row[$colMap['so_quyet_dinh_ldtt']] ?? '')) : null;
        $soQdCstdRow = isset($colMap['so_quyet_dinh_cstd']) ? trim((string) ($row[$colMap['so_quyet_dinh_cstd']] ?? '')) : null;
        $soQdBkUbndRow = isset($colMap['so_quyet_dinh_bk_ubnd']) ? trim((string) ($row[$colMap['so_quyet_dinh_bk_ubnd']] ?? '')) : null;
        $soQdBkTtcpRow = isset($colMap['so_quyet_dinh_bk_ttcp']) ? trim((string) ($row[$colMap['so_quyet_dinh_bk_ttcp']] ?? '')) : null;

        $xepLoai = $this->mapXepLoai($xepLoaiRaw);
        $soSangKien = $this->mapSoSangKien($sangKienRaw);
        $coLdtt = $this->isMarked($ldttRaw) || ! empty($soQdLdttRow);
        $coGiayKhen = $this->isMarked($giayKhenRaw);
        $coCstd = $this->isMarked($cstdRaw) || ! empty($soQdCstdRow);
        $coBangKhen = $this->isMarked($bangKhenRaw) || ! empty($soQdBkUbndRow);
        $coBkTtcp = $this->isMarked($bkTtcpRaw) || ! empty($soQdBkTtcpRow);

        $soQdLdtt = ! empty($soQdLdttRow) ? $soQdLdttRow : ($headerDecisions['ldtt'] ?? null);
        $soQdCstd = ! empty($soQdCstdRow) ? $soQdCstdRow : ($headerDecisions['cstd'] ?? null);
        $soQdBkUbnd = ! empty($soQdBkUbndRow) ? $soQdBkUbndRow : ($headerDecisions['bk_ubnd'] ?? null);
        $soQdBkTtcp = ! empty($soQdBkTtcpRow) ? $soQdBkTtcpRow : ($headerDecisions['bk_ttcp'] ?? null);

        // Quyết định dùng chung nếu có
        if (empty($soQdLdtt) && ! empty($soQdThiDuaCoSo)) {
            $soQdLdtt = $soQdThiDuaCoSo;
        }
        if (empty($soQdCstd) && ! empty($soQdThiDuaCoSo)) {
            $soQdCstd = $soQdThiDuaCoSo;
        }

        // Cả khối năm không có dữ liệu gì -> bỏ qua
        if ($xepLoai === null && $soSangKien === 0 && ! $coGiayKhen && ! $coBangKhen && ! $coBkTtcp && ! $coLdtt && ! $coCstd
            && empty($soQdXepLoai) && empty($soQdSangKien) && empty($soQdThiDuaCoSo) && empty($soQdLdttRow) && empty($soQdCstdRow)) {
            return;
        }

        $existing = AnnualRecord::where('employee_id', $employee->id)
            ->where('nam', $block['nam'])
            ->first();

        $data = [
            'xep_loai' => $xepLoai,
            'so_sang_kien' => $soSangKien,
            'lao_dong_tien_tien' => $coLdtt,
            'giay_khen' => $coGiayKhen,
            'giay_khen_khac' => $coGiayKhen && $xepLoai !== 'hoan_thanh_xuat_sac',
            'chien_si_thi_dua' => $coCstd,
            'bang_khen_bo_nganh_tinh' => $coBangKhen,
            'bang_khen_chinh_phu' => $coBkTtcp,
            'so_quyet_dinh_xep_loai' => ! empty($soQdXepLoai) ? $soQdXepLoai : null,
            'so_quyet_dinh_sang_kien' => ! empty($soQdSangKien) ? $soQdSangKien : null,
            'so_quyet_dinh_thi_dua_co_so' => ! empty($soQdThiDuaCoSo) ? $soQdThiDuaCoSo : ($soQdLdtt ?: $soQdCstd),
            'so_quyet_dinh_ldtt' => $coLdtt ? $soQdLdtt : null,
            'so_quyet_dinh_cstd' => $coCstd ? $soQdCstd : null,
            'so_quyet_dinh_bk_ubnd' => $coBangKhen ? $soQdBkUbnd : null,
            'so_quyet_dinh_bk_ttcp' => $coBkTtcp ? $soQdBkTtcp : null,
        ];

        if ($existing) {
            $existing->update($data);
            $this->updatedRecords++;

            return;
        }

        AnnualRecord::create($data + [
            'employee_id' => $employee->id,
            'nam' => $block['nam'],
        ]);

        $this->importedRecords++;
    }

    private function resolveEmployee(string $cccd, string $hoTen, $ngaySinhRaw, ?string $khoaPhong = null): Employee
    {
        $user = User::where('cccd', $cccd)->with('employee')->first();

        if ($user && $user->employee) {
            if ($khoaPhong && empty($user->employee->khoa_phong)) {
                $user->employee->update(['khoa_phong' => $khoaPhong]);
                $this->ensureDepartmentExists($khoaPhong);
            }

            return $user->employee;
        }

        $ngaySinh = $this->mapNgaySinh($ngaySinhRaw);

        return DB::transaction(function () use ($cccd, $hoTen, $ngaySinh, $khoaPhong, $user) {
            $employee = Employee::create([
                'ma_nhan_vien' => $cccd,
                'ho_ten' => $hoTen,
                'ngay_sinh' => $ngaySinh,
                'khoa_phong' => $khoaPhong,
            ]);

            if ($khoaPhong) {
                $this->ensureDepartmentExists($khoaPhong);
            }

            $this->importedEmployees++;

            if ($user) {
                $user->update(['employee_id' => $employee->id]);
            } else {
                $employee->user()->create([
                    'name' => $hoTen,
                    'cccd' => $cccd,
                    'password' => Hash::make(User::DEFAULT_PASSWORD),
                    'role' => 'employee',
                    'must_change_password' => true,
                ]);

                $this->importedAccounts++;
                $this->newAccounts[$cccd] = User::DEFAULT_PASSWORD;
            }

            return $employee;
        });
    }

    private function ensureDepartmentExists(string $tenKhoaPhong): void
    {
        $ten = trim($tenKhoaPhong);
        if ($ten === '') {
            return;
        }

        Department::firstOrCreate(['ten_khoa_phong' => $ten]);
    }

    private function mapXepLoai($value): ?string
    {
        $key = $this->normalize($value);

        return match ($key) {
            'xs', 'xuatsac', 'hoanthanhxuatsac' => 'hoan_thanh_xuat_sac',
            't', 'tot', 'hoanthanhtot' => 'hoan_thanh_tot',
            'ht', 'hoanthanh' => 'hoan_thanh',
            'kht', 'khonghoanthanh' => 'khong_hoan_thanh',
            default => null,
        };
    }

    private function mapSoSangKien($value): int
    {
        if ($value === null || trim((string) $value) === '') {
            return 0;
        }

        $cleaned = trim((string) $value);

        if (is_numeric($cleaned)) {
            return max(0, (int) $cleaned);
        }

        return $this->isMarked($value) ? 1 : 0;
    }

    private function isMarked($value): bool
    {
        if ($value === null) {
            return false;
        }

        $str = trim(mb_strtolower((string) $value));

        return in_array($str, ['x', 'v', '1', 'c', 'co', 'yes', 'true', 'đạt', 'dat'], true);
    }

    private function mapNgaySinh($value): ?string
    {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }

        if (is_numeric($value)) {
            try {
                return ExcelDate::excelToDateTimeObject((float) $value)->format('Y-m-d');
            } catch (\Throwable) {
                return null;
            }
        }

        $str = trim((string) $value);

        if (preg_match('/^(\d{1,2})[\/\-\.](\d{1,2})[\/\-\.](\d{4})$/', $str, $m)) {
            return sprintf('%04d-%02d-%02d', (int) $m[3], (int) $m[2], (int) $m[1]);
        }

        if (preg_match('/^(\d{4})[\/\-\.](\d{1,2})[\/\-\.](\d{1,2})$/', $str, $m)) {
            return sprintf('%04d-%02d-%02d', (int) $m[1], (int) $m[2], (int) $m[3]);
        }

        return null;
    }

    private function cleanCccd($value): string
    {
        if ($value === null) {
            return '';
        }

        return preg_replace('/\D/', '', (string) $value) ?? '';
    }

    private function normalize($value): string
    {
        if ($value === null) {
            return '';
        }

        $text = mb_strtolower(trim((string) $value), 'UTF-8');
        $text = preg_replace('/[áàảãạăắằẳẵặâấầẩẫậ]/u', 'a', $text) ?? $text;
        $text = preg_replace('/[éèẻẽẹêếềểễệ]/u', 'e', $text) ?? $text;
        $text = preg_replace('/[íìỉĩị]/u', 'i', $text) ?? $text;
        $text = preg_replace('/[óòỏõọôốồổỗộơớờởỡợ]/u', 'o', $text) ?? $text;
        $text = preg_replace('/[úùủũụưứừửữự]/u', 'u', $text) ?? $text;
        $text = preg_replace('/[ýỳỷỹỵ]/u', 'y', $text) ?? $text;
        $text = preg_replace('/đ/u', 'd', $text) ?? $text;

        return preg_replace('/[^a-z0-9]/', '', $text) ?? '';
    }

    public function importedEmployeesCount(): int
    {
        return $this->importedEmployees;
    }

    public function importedAccountsCount(): int
    {
        return $this->importedAccounts;
    }

    public function importedRecordsCount(): int
    {
        return $this->importedRecords;
    }

    public function updatedRecordsCount(): int
    {
        return $this->updatedRecords;
    }

    public function rowErrors(): array
    {
        return $this->rowErrors;
    }

    public function newAccounts(): array
    {
        return $this->newAccounts;
    }
}
