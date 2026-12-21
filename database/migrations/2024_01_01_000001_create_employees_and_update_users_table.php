<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Gộp chung 1 file: tạo bảng employees TRƯỚC, sau đó mới thêm cột role/employee_id/is_active
 * vào bảng users (có khoá ngoại trỏ tới employees). Gộp lại để tránh lỗi thứ tự chạy migration
 * giữa nhiều file riêng lẻ (employees phải tồn tại trước khi users tham chiếu tới nó).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('ma_nhan_vien')->unique();
            $table->string('ho_ten');
            $table->string('khoa_phong')->nullable();
            $table->string('chuc_vu')->nullable();
            $table->date('ngay_vao_lam')->nullable();
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            // role: admin = quản trị viên (nhập liệu toàn viện), employee = nhân viên (chỉ xem của mình)
            $table->enum('role', ['admin', 'employee'])->default('employee')->after('email');
            $table->foreignId('employee_id')->nullable()
                ->constrained('employees')->nullOnDelete()->after('role');
            // Cho phép admin khoá tài khoản nhân viên mà không cần xoá dữ liệu
            $table->boolean('is_active')->default(true)->after('employee_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('employee_id');
            $table->dropColumn(['role', 'is_active']);
        });

        Schema::dropIfExists('employees');
    }
};
