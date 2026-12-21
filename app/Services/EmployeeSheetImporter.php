<?php

namespace App\Services;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

/**
 * Nạp danh sách nhân viên từ Excel/CSV và cấp tài khoản đăng nhập.
 *
 * Nhận cả 2 kiểu tiêu đề cột, không phân biệt hoa thường và dấu tiếng Việt:
 * - Kiểu tiếng Việt (giống danh sách nhân sự của bệnh viện):
 *   "Họ và tên", "Khoa/Phòng", "Đối tượng", "Vị trí việc làm", "Chức danh",
 *   "Số điện thoại", "CCCD", "Ghi chú"
 * - Kiểu tên cột kỹ thuật (giống file mẫu tải từ hệ thống):
 *   ho_ten, khoa_phong, doi_tuong, vi_tri_viec_lam, chuc_danh, so_dien_thoai,
 *   cccd, ghi_chu, ma_nhan_vien, ngay_sinh, ngay_vao_lam, password, role
 *
 * Quy tắc:
 * - CCCD là khoá duy nhất, đồng thời là tên đăng nhập.
 * - Chưa có mã nhân viên thì dùng luôn CCCD làm mã.
 * - Mật khẩu để trống -> dùng mặc định Admin@123, bắt buộc đổi ở lần đăng nhập đầu.
 * - Khoa/phòng chưa có trong danh mục sẽ được tự thêm vào danh mục.
 */
class EmployeeSheetImporter
{
    private int $importedEmployees = 0;

    private int $importedAccounts = 0;

    private int $updatedEmployees = 0;

    private int $createdDepartments = 0;

    private int $skippedDuplicates = 0;

    private array $rowErrors = [];

    /** @var array<string, string> CCCD => mật khẩu vừa cấp */
    private array $newAccounts = [];

    /** Tiêu đề cột (đã chuẩn hoá) => tên trường trong hệ thống */
    private const HEADER_MAP = [
        'manhanvien' => 'ma_nhan_vien', 'manv' => 'ma_nhan_vien',
        'hovaten' => 'ho_ten', 'hoten' => 'ho_ten', 'hova ten' => 'ho_ten',
        'ngaysinh' => 'ngay_sinh', 'ngaythangnamsinh' => 'ngay_sinh',
        'cccd' => 'cccd', 'socccd' => 'cccd', 'cancuoccongdan' => 'cccd',
        'khoaphong' => 'khoa_phong', 'khoa' => 'khoa_phong', 'phong' => 'khoa_phong',
        'doituong' => 'doi_tuong',
        'vitrivieclam' => 'vi_tri_viec_lam', 'vitri' => 'vi_tri_viec_lam',
        'chucdanh' => 'chuc_danh',
        'chucvu' => 'chuc_vu',
        'sodienthoai' => 'so_dien_thoai', 'dienthoai' => 'so_dien_thoai', 'sdt' => 'so_dien_thoai',
        'ngayvaolam' => 'ngay_vao_lam',
        'ghichu' => 'ghi_chu',
        'password' => 'password', 'matkhau' => 'password',
        'role' => 'role', 'quyen' => 'role', 'phanquyen' => 'role',
    ];

    public function import(string $path): void
    {
        $spreadsheet = IOFactory::load($path);

        foreach ($spreadsheet->getAllSheets() as $sheet) {
            $rows = $sheet->toArray(null, true, false, false);

            if (count($rows) < 2) {
                continue;
            }

            $columns = $this->mapHeaders($rows[0]);

            // Sheet không có cột CCCD và họ tên -> không phải danh sách nhân viên, bỏ qua
            if (! in_array('cccd', $columns, true) || ! in_array('ho_ten', $columns, true)) {
                continue;
            }

            foreach (array_slice($rows, 1) as $index => $row) {
                $this->importRow($sheet->getTitle(), $index + 2, $columns, $row);
            }
        }
    }

    /** @return array<int, string> chỉ số cột => tên trường */
    private function mapHeaders(array $headerRow): array
    {
        $columns = [];

        foreach ($headerRow as $index => $header) {
            $key = $this->normalize($header);

            if (isset(self::HEADER_MAP[$key])) {
                $columns[$index] = self::HEADER_MAP[$key];
            }
        }

        return $columns;
    }

    private function importRow(string $sheetTitle, int $rowNumber, array $columns, array $row): void
    {
        $data = [];

        foreach ($columns as $index => $field) {
            $value = $row[$index] ?? null;
            $data[$field] = is_string($value) ? trim($value) : $value;
        }

        $hoTen = trim((string) ($data['ho_ten'] ?? ''));
        $cccd = $this->cleanCccd($data['cccd'] ?? null);

        if ($hoTen === '' && $cccd === '') {
            return; // dòng trống
        }

        if ($hoTen === '') {
            $this->rowErrors[] = "[{$sheetTitle}] Dòng {$rowNumber}: thiếu họ tên.";

            return;
        }

        if (! preg_match('/^\d{12}$/', $cccd)) {
            $label = $cccd === '' ? 'để trống' : "\"{$cccd}\"";
            $this->rowErrors[] = "[{$sheetTitle}] Dòng {$rowNumber} ({$hoTen}): CCCD {$label} không đúng 12 số.";

            return;
        }

        $khoaPhong = $this->blankToNull($data['khoa_phong'] ?? null);

        if ($khoaPhong !== null) {
            $this->ensureDepartment($khoaPhong);
        }

        $fields = [
            'ho_ten' => $hoTen,
            'ngay_sinh' => $this->mapDate($data['ngay_sinh'] ?? null),
            'khoa_phong' => $khoaPhong,
            'doi_tuong' => $this->blankToNull($data['doi_tuong'] ?? null),
            'vi_tri_viec_lam' => $this->blankToNull($data['vi_tri_viec_lam'] ?? null),
            'chuc_danh' => $this->blankToNull($data['chuc_danh'] ?? null),
            'so_dien_thoai' => $this->cleanPhone($data['so_dien_thoai'] ?? null),
            'chuc_vu' => $this->blankToNull($data['chuc_vu'] ?? null),
            'ngay_vao_lam' => $this->mapDate($data['ngay_vao_lam'] ?? null),
            'ghi_chu' => $this->blankToNull($data['ghi_chu'] ?? null),
        ];

        // Chưa có cột "Vị trí việc làm" riêng thì lấy chức vụ làm vị trí và ngược lại,
        // để trang hồ sơ luôn hiển thị được một trong hai.
        $fields['chuc_vu'] ??= $fields['vi_tri_viec_lam'];

        $maNhanVien = $this->blankToNull($data['ma_nhan_vien'] ?? null) ?? $cccd;
        $role = $this->normalize($data['role'] ?? '') === 'admin' ? 'admin' : 'employee';
        $password = trim((string) ($data['password'] ?? '')) ?: User::DEFAULT_PASSWORD;

        $user = User::where('cccd', $cccd)->with('employee')->first();

        // Đã có người này trong hệ thống -> cập nhật thông tin, không tạo trùng
        if ($user && $user->employee) {
            $user->employee->update($fields);
            $this->updatedEmployees++;

            return;
        }

        if (Employee::where('ma_nhan_vien', $maNhanVien)->exists()) {
            $this->skippedDuplicates++;

            return;
        }

        DB::transaction(function () use ($fields, $maNhanVien, $cccd, $hoTen, $password, $role, $user) {
            $employee = Employee::create($fields + ['ma_nhan_vien' => $maNhanVien]);
            $this->importedEmployees++;

            if ($user) {
                $user->update(['employee_id' => $employee->id]);

                return;
            }

            $employee->user()->create([
                'name' => $hoTen,
                'cccd' => $cccd,
                'password' => Hash::make($password),
                'role' => $role,
                'must_change_password' => true,
            ]);

            $this->importedAccounts++;
            $this->newAccounts[$cccd] = $password;
        });
    }

    private function ensureDepartment(string $tenKhoaPhong): void
    {
        $exists = Department::where('ten_khoa_phong', $tenKhoaPhong)->exists();

        if ($exists) {
            return;
        }

        Department::create(['ten_khoa_phong' => $tenKhoaPhong]);
        $this->createdDepartments++;
    }

    private function mapDate($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value)) {
            try {
                return ExcelDate::excelToDateTimeObject((float) $value)->format('Y-m-d');
            } catch (\Throwable) {
                return null;
            }
        }

        $text = trim((string) $value);

        // Ưu tiên hiểu theo kiểu Việt Nam: ngày/tháng/năm
        if (preg_match('#^(\d{1,2})[/-](\d{1,2})[/-](\d{4})$#', $text, $m)) {
            return sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
        }

        try {
            return (new \DateTimeImmutable($text))->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
    }

    private function cleanPhone($value): ?string
    {
        $phone = preg_replace('/[^\d+]/', '', (string) $value) ?? '';

        return $phone === '' ? null : $phone;
    }

    /** Excel hay bỏ số 0 đầu khi ô để kiểu số -> bù lại cho đủ 12 chữ số */
    private function cleanCccd($value): string
    {
        $cccd = preg_replace('/\D/', '', (string) $value) ?? '';

        return $cccd === '' ? '' : str_pad($cccd, 12, '0', STR_PAD_LEFT);
    }

    private function blankToNull($value): ?string
    {
        $text = trim((string) ($value ?? ''));

        return $text === '' ? null : $text;
    }

    /** Bỏ dấu, bỏ ký tự đặc biệt, chuyển thường — để so khớp tiêu đề cột linh hoạt */
    private function normalize($value): string
    {
        $text = mb_strtolower(trim((string) $value));

        $map = [
            'à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ' => 'a',
            'è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ' => 'e',
            'ì|í|ị|ỉ|ĩ' => 'i',
            'ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ' => 'o',
            'ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ' => 'u',
            'ỳ|ý|ỵ|ỷ|ỹ' => 'y',
            'đ' => 'd',
        ];

        foreach ($map as $pattern => $replacement) {
            $text = preg_replace("/({$pattern})/u", $replacement, $text);
        }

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

    public function updatedEmployeesCount(): int
    {
        return $this->updatedEmployees;
    }

    public function createdDepartmentsCount(): int
    {
        return $this->createdDepartments;
    }

    public function skippedDuplicatesCount(): int
    {
        return $this->skippedDuplicates;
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
