<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Hệ thống đã chuyển hẳn sang đăng nhập bằng CCCD, không còn thu thập email
 * nữa. Nới lỏng ràng buộc NOT NULL trên cột email (vẫn giữ cột lại, chỉ để
 * tương thích nội bộ với Laravel — không dùng để đăng nhập).
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE users MODIFY email VARCHAR(255) NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE users MODIFY email VARCHAR(255) NOT NULL');
    }
};
