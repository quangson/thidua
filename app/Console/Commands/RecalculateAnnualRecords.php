<?php

namespace App\Console\Commands;

use App\Models\AnnualRecord;
use App\Services\EmulationEvaluator;
use Illuminate\Console\Command;

/**
 * Tính lại TOÀN BỘ danh hiệu (LĐTT, Giấy khen, CSTĐ, đề xuất Bằng khen, ghi chú)
 * cho tất cả các năm đã nhập — dùng khi công thức thay đổi hoặc khi dữ liệu cũ
 * chưa được lưu lại sau khi cập nhật hệ thống (ví dụ sau khi đổi "sáng kiến"
 * từ checkbox sang nhập số).
 *
 * Xử lý theo đúng thứ tự năm tăng dần cho từng nhân viên, để năm sau luôn
 * tham chiếu đúng kết quả MỚI NHẤT của năm trước đó.
 */
class RecalculateAnnualRecords extends Command
{
    protected $signature = 'annual-records:recalculate';

    protected $description = 'Tính lại toàn bộ danh hiệu thi đua, ghi chú và đề xuất Bằng khen cho tất cả các năm đã nhập';

    public function handle(EmulationEvaluator $evaluator): int
    {
        $records = AnnualRecord::orderBy('employee_id')->orderBy('nam')->get();

        if ($records->isEmpty()) {
            $this->info('Chưa có dữ liệu thi đua nào để tính lại.');

            return self::SUCCESS;
        }

        $bar = $this->output->createProgressBar($records->count());
        $bar->start();

        foreach ($records as $record) {
            $evaluator->evaluate($record->fresh());
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("Đã tính lại {$records->count()} bản ghi thi đua.");

        return self::SUCCESS;
    }
}
