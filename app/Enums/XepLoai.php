<?php

namespace App\Enums;

enum XepLoai: string
{
    case KhongHoanThanh = 'khong_hoan_thanh';
    case HoanThanh = 'hoan_thanh';
    case HoanThanhTot = 'hoan_thanh_tot';
    case HoanThanhXuatSac = 'hoan_thanh_xuat_sac';

    public function label(): string
    {
        return match ($this) {
            self::KhongHoanThanh => 'Không hoàn thành',
            self::HoanThanh => 'Hoàn thành',
            self::HoanThanhTot => 'Hoàn thành tốt',
            self::HoanThanhXuatSac => 'Hoàn thành xuất sắc',
        };
    }
}
