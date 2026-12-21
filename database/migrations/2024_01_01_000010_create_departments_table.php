<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Danh mục Khoa/phòng — dùng làm nguồn lựa chọn khi thêm/sửa nhân viên,
 * thay vì gõ tay tự do (dễ sai chính tả, không đồng nhất tên gọi).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('ma_khoa_phong', 50)->nullable()->unique();
            $table->string('ten_khoa_phong');
            $table->string('mo_ta')->nullable();
            $table->timestamps();

            $table->unique('ten_khoa_phong');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
