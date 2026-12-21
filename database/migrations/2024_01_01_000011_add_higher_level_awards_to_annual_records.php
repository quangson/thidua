<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Thêm 2 danh hiệu cấp cao hơn Bằng khen UBND, do admin tick tay khi có
 * quyết định thực tế (không tự động tính theo công thức như Bằng khen UBND).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('annual_records', function (Blueprint $table) {
            $table->boolean('bang_khen_bo_nganh_tinh')->default(false)->after('de_xuat_bang_khen');
            $table->boolean('bang_khen_chinh_phu')->default(false)->after('bang_khen_bo_nganh_tinh');
        });
    }

    public function down(): void
    {
        Schema::table('annual_records', function (Blueprint $table) {
            $table->dropColumn(['bang_khen_bo_nganh_tinh', 'bang_khen_chinh_phu']);
        });
    }
};
