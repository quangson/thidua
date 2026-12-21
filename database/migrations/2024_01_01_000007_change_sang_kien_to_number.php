<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Đổi mục sáng kiến từ checkbox (có/không) sang nhập SỐ LƯỢNG sáng kiến trong năm.
 * Chuyển dữ liệu cũ (nếu có) sang trước khi xoá cột cũ.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('annual_records', function (Blueprint $table) {
            $table->unsignedInteger('so_sang_kien')->default(0)->after('xep_loai');
        });

        // Chuyển dữ liệu cũ: đã tick "có sáng kiến" -> tạm tính là 1 sáng kiến
        DB::table('annual_records')
            ->where('co_de_tai_sang_kien', true)
            ->update(['so_sang_kien' => 1]);

        Schema::table('annual_records', function (Blueprint $table) {
            $table->dropColumn('co_de_tai_sang_kien');
        });
    }

    public function down(): void
    {
        Schema::table('annual_records', function (Blueprint $table) {
            $table->boolean('co_de_tai_sang_kien')->default(false)->after('xep_loai');
        });

        DB::table('annual_records')
            ->where('so_sang_kien', '>', 0)
            ->update(['co_de_tai_sang_kien' => true]);

        Schema::table('annual_records', function (Blueprint $table) {
            $table->dropColumn('so_sang_kien');
        });
    }
};
