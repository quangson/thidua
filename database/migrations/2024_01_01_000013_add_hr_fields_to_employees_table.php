<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Bổ sung các trường nhân sự có trong danh sách nhân viên của bệnh viện:
 * đối tượng (Viên chức / HĐLĐ 68 / HĐ khoán...), vị trí việc làm, chức danh,
 * số điện thoại và ghi chú.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->string('doi_tuong')->nullable()->after('khoa_phong');
            $table->string('vi_tri_viec_lam')->nullable()->after('doi_tuong');
            $table->string('chuc_danh')->nullable()->after('vi_tri_viec_lam');
            $table->string('so_dien_thoai', 20)->nullable()->after('chuc_danh');
            $table->string('ghi_chu')->nullable()->after('ngay_vao_lam');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn(['doi_tuong', 'vi_tri_viec_lam', 'chuc_danh', 'so_dien_thoai', 'ghi_chu']);
        });
    }
};
