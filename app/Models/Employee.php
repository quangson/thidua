<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'ma_nhan_vien', 'ho_ten', 'ngay_sinh', 'khoa_phong', 'doi_tuong',
        'vi_tri_viec_lam', 'chuc_danh', 'so_dien_thoai', 'chuc_vu', 'ngay_vao_lam', 'ghi_chu',
    ];

    protected $casts = [
        'ngay_sinh' => 'date',
        'ngay_vao_lam' => 'date',
    ];

    public function annualRecords(): HasMany
    {
        return $this->hasMany(AnnualRecord::class);
    }

    // Mỗi nhân viên được cấp 1 tài khoản đăng nhập riêng (đăng nhập vào chỉ xem của mình)
    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }
}
