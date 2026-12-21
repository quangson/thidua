<?php

namespace App\Imports;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

/**
 * Import danh sách nhân viên từ Excel/CSV — mỗi dòng có thể tạo CẢ hồ sơ nhân
 * viên LẪN tài khoản đăng nhập (nếu điền cột cccd). Cột password để trống thì
 * dùng mật khẩu mặc định Admin@123 (bắt buộc đổi ở lần đăng nhập đầu, trừ khi
 * tài khoản đó là admin).
 *
 * Cột tiêu đề bắt buộc đúng tên (xem file mẫu tải tại trang danh sách):
 * ma_nhan_vien, ho_ten, khoa_phong, chuc_vu, ngay_vao_lam, cccd, password, role
 */
class EmployeesImport implements ToCollection, WithHeadingRow
{
    private int $importedEmployees = 0;

    private int $importedAccounts = 0;

    private int $skippedDuplicates = 0;

    private array $rowErrors = [];

    /** @var array<string, string> mã_nhân_viên => mật khẩu đang dùng */
    private array $generatedPasswords = [];

    public function collection(Collection $rows): void
    {
        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2; // +1 vì heading row, +1 vì index bắt đầu từ 0

            $data = [
                'ma_nhan_vien' => trim((string) ($row['ma_nhan_vien'] ?? '')),
                'ho_ten' => trim((string) ($row['ho_ten'] ?? '')),
                'khoa_phong' => $this->blankToNull($row['khoa_phong'] ?? null),
                'chuc_vu' => $this->blankToNull($row['chuc_vu'] ?? null),
                'ngay_sinh' => $this->blankToNull($row['ngay_sinh'] ?? null),
                'ngay_vao_lam' => $this->blankToNull($row['ngay_vao_lam'] ?? null),
                'cccd' => $this->cleanCccd($row['cccd'] ?? null),
                'password' => trim((string) ($row['password'] ?? '')),
                'role' => trim((string) ($row['role'] ?? '')) ?: 'employee',
            ];

            $validator = Validator::make($data, [
                'ma_nhan_vien' => ['required', 'string', 'max:50'],
                'ho_ten' => ['required', 'string', 'max:255'],
                'ngay_sinh' => ['nullable', 'date'],
                'ngay_vao_lam' => ['nullable', 'date'],
                'cccd' => ['nullable', 'digits:12'],
                'role' => ['nullable', Rule::in(['admin', 'employee'])],
            ]);

            if ($validator->fails()) {
                $this->rowErrors[] = "Dòng {$rowNumber}: ".implode(', ', $validator->errors()->all());

                continue;
            }

            if (Employee::where('ma_nhan_vien', $data['ma_nhan_vien'])->exists()) {
                $this->skippedDuplicates++;

                continue;
            }

            if ($data['cccd'] !== '' && User::where('cccd', $data['cccd'])->exists()) {
                $this->rowErrors[] = "Dòng {$rowNumber}: CCCD {$data['cccd']} đã được dùng cho tài khoản khác.";

                continue;
            }

            DB::transaction(function () use ($data) {
                $employee = Employee::create([
                    'ma_nhan_vien' => $data['ma_nhan_vien'],
                    'ho_ten' => $data['ho_ten'],
                    'ngay_sinh' => $data['ngay_sinh'],
                    'khoa_phong' => $data['khoa_phong'],
                    'chuc_vu' => $data['chuc_vu'],
                    'ngay_vao_lam' => $data['ngay_vao_lam'],
                ]);

                $this->importedEmployees++;

                if ($data['cccd'] !== '') {
                    $password = $data['password'] !== '' ? $data['password'] : User::DEFAULT_PASSWORD;

                    $employee->user()->create([
                        'name' => $employee->ho_ten,
                        'cccd' => $data['cccd'],
                        'password' => Hash::make($password),
                        'role' => $data['role'],
                        'must_change_password' => $data['role'] === 'employee',
                    ]);

                    $this->importedAccounts++;
                    $this->generatedPasswords[$data['ma_nhan_vien']] = $password;
                }
            });
        }
    }

    /** Excel hay bỏ số 0 đầu khi ô để kiểu số -> bù lại cho đủ 12 chữ số */
    private function cleanCccd($value): string
    {
        $cccd = preg_replace('/\\D/', '', (string) $value) ?? '';

        return $cccd === '' ? '' : str_pad($cccd, 12, '0', STR_PAD_LEFT);
    }

    private function blankToNull($value)
    {
        $value = is_string($value) ? trim($value) : $value;

        return $value === '' ? null : $value;
    }

    public function importedEmployeesCount(): int
    {
        return $this->importedEmployees;
    }

    public function importedAccountsCount(): int
    {
        return $this->importedAccounts;
    }

    public function skippedDuplicatesCount(): int
    {
        return $this->skippedDuplicates;
    }

    public function rowErrors(): array
    {
        return $this->rowErrors;
    }

    public function generatedPasswords(): array
    {
        return $this->generatedPasswords;
    }
}
