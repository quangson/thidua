<?php

namespace App\Imports;

use App\Models\Department;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

/**
 * Import danh mục khoa/phòng từ Excel/CSV.
 * Cột tiêu đề bắt buộc đúng tên: ma_khoa_phong, ten_khoa_phong, mo_ta
 * (ma_khoa_phong và mo_ta có thể để trống).
 */
class DepartmentsImport implements ToCollection, WithHeadingRow
{
    private int $imported = 0;

    private int $skippedDuplicates = 0;

    private array $rowErrors = [];

    public function collection(Collection $rows): void
    {
        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2;

            $data = [
                'ma_khoa_phong' => $this->blankToNull($row['ma_khoa_phong'] ?? null),
                'ten_khoa_phong' => trim((string) ($row['ten_khoa_phong'] ?? '')),
                'mo_ta' => $this->blankToNull($row['mo_ta'] ?? null),
            ];

            $validator = Validator::make($data, [
                'ten_khoa_phong' => ['required', 'string', 'max:255'],
                'ma_khoa_phong' => ['nullable', 'string', 'max:50'],
            ]);

            if ($validator->fails()) {
                $this->rowErrors[] = "Dòng {$rowNumber}: ".implode(', ', $validator->errors()->all());

                continue;
            }

            $exists = Department::where('ten_khoa_phong', $data['ten_khoa_phong'])
                ->orWhere(function ($q) use ($data) {
                    if ($data['ma_khoa_phong']) {
                        $q->where('ma_khoa_phong', $data['ma_khoa_phong']);
                    }
                })
                ->exists();

            if ($exists) {
                $this->skippedDuplicates++;

                continue;
            }

            Department::create($data);
            $this->imported++;
        }
    }

    private function blankToNull($value)
    {
        $value = is_string($value) ? trim($value) : $value;

        return $value === '' ? null : $value;
    }

    public function importedCount(): int
    {
        return $this->imported;
    }

    public function skippedDuplicatesCount(): int
    {
        return $this->skippedDuplicates;
    }

    public function rowErrors(): array
    {
        return $this->rowErrors;
    }
}
