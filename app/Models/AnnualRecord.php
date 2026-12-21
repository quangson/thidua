<?php

namespace App\Models;

use App\Enums\XepLoai;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AnnualRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'nam', 'xep_loai', 'so_sang_kien',
        'lao_dong_tien_tien', 'giay_khen', 'chien_si_thi_dua',
        'giay_khen_khac', 'bang_khen_bo_nganh_tinh', 'bang_khen_chinh_phu', 'de_xuat_bkttcp',
        'so_quyet_dinh', 'file_dinh_kem', 'ghi_chu',
        'so_quyet_dinh_xep_loai', 'file_xep_loai',
        'so_quyet_dinh_sang_kien', 'file_sang_kien',
        'so_quyet_dinh_thi_dua_co_so', 'file_thi_dua_co_so',
        'so_quyet_dinh_ldtt', 'file_ldtt',
        'so_quyet_dinh_cstd', 'file_cstd',
        'so_quyet_dinh_bk_ubnd', 'file_bk_ubnd',
        'so_quyet_dinh_bk_ttcp', 'file_bk_ttcp',
        'created_by', 'updated_by',
    ];

    protected $casts = [
        'xep_loai' => XepLoai::class,
        'so_sang_kien' => 'integer',
        'lao_dong_tien_tien' => 'boolean',
        'giay_khen' => 'boolean',
        'giay_khen_khac' => 'boolean',
        'chien_si_thi_dua' => 'boolean',
        'de_xuat_bang_khen' => 'boolean',
        'bang_khen_bo_nganh_tinh' => 'boolean',
        'bang_khen_chinh_phu' => 'boolean',
        'de_xuat_bkttcp' => 'boolean',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function achievements(): HasMany
    {
        return $this->hasMany(Achievement::class);
    }

    public function previousYear(): ?self
    {
        return static::where('employee_id', $this->employee_id)
            ->where('nam', $this->nam - 1)
            ->first();
    }

    public function nextYear(): ?self
    {
        return static::where('employee_id', $this->employee_id)
            ->where('nam', $this->nam + 1)
            ->first();
    }
}
