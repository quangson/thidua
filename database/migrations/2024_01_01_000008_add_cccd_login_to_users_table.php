<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Chuyển đăng nhập từ email sang số CCCD (12 số), và thêm cờ bắt buộc đổi
 * mật khẩu ở lần đăng nhập đầu tiên (dùng cho tài khoản mới tạo với mật
 * khẩu mặc định Admin@123).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('cccd', 12)->nullable()->unique()->after('email');
            $table->boolean('must_change_password')->default(false)->after('cccd');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['cccd', 'must_change_password']);
        });
    }
};
