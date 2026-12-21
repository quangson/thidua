<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /** Mật khẩu mặc định cấp cho tài khoản mới — bắt buộc đổi ở lần đăng nhập đầu tiên */
    public const DEFAULT_PASSWORD = 'Admin@123';

    protected $fillable = [
        'name', 'email', 'cccd', 'password', 'role', 'employee_id', 'is_active', 'must_change_password',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'must_change_password' => 'boolean',
    ];

    // Liên kết tài khoản đăng nhập <-> hồ sơ nhân viên
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isManager(): bool
    {
        return $this->isAdmin();
    }

    public function isEmployee(): bool
    {
        return $this->role === 'employee';
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            'admin' => 'Quản lý / Quản trị viên',
            default => 'Nhân viên',
        };
    }

    public function hasEmployeeProfile(): bool
    {
        return $this->employee_id !== null;
    }
}
