<?php

namespace App\Observers;

use App\Models\AnnualRecord;
use App\Services\EmulationEvaluator;
use Illuminate\Support\Facades\Auth;

class AnnualRecordObserver
{
    public function creating(AnnualRecord $record): void
    {
        $record->created_by ??= Auth::id();
        $record->updated_by = Auth::id();
    }

    public function updating(AnnualRecord $record): void
    {
        $record->updated_by = Auth::id();
    }

    public function saved(AnnualRecord $record): void
    {
        // Sau khi lưu dữ liệu nhập tay (xep_loai, so_sang_kien...), tự động tính lại các danh hiệu
        app(EmulationEvaluator::class)->evaluate($record);
    }
}
