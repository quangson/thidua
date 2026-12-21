<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('annual_records', function (Blueprint $table) {
            // 1. Quyết định & File xếp loại năm
            $table->string('so_quyet_dinh_xep_loai', 100)->nullable()->after('xep_loai');
            $table->string('file_xep_loai', 255)->nullable()->after('so_quyet_dinh_xep_loai');

            // 2. Quyết định & File Lao động tiên tiến
            $table->string('so_quyet_dinh_ldtt', 100)->nullable()->after('lao_dong_tien_tien');
            $table->string('file_ldtt', 255)->nullable()->after('so_quyet_dinh_ldtt');

            // 3. Quyết định & File Chiến sĩ thi đua
            $table->string('so_quyet_dinh_cstd', 100)->nullable()->after('chien_si_thi_dua');
            $table->string('file_cstd', 255)->nullable()->after('so_quyet_dinh_cstd');

            // 4. Quyết định & File Bằng khen UBND
            $table->string('so_quyet_dinh_bk_ubnd', 100)->nullable()->after('bang_khen_bo_nganh_tinh');
            $table->string('file_bk_ubnd', 255)->nullable()->after('so_quyet_dinh_bk_ubnd');

            // 5. Quyết định & File Bằng khen Thủ tướng Chính phủ
            $table->string('so_quyet_dinh_bk_ttcp', 100)->nullable()->after('bang_khen_chinh_phu');
            $table->string('file_bk_ttcp', 255)->nullable()->after('so_quyet_dinh_bk_ttcp');
        });
    }

    public function down(): void
    {
        Schema::table('annual_records', function (Blueprint $table) {
            $table->dropColumn([
                'so_quyet_dinh_xep_loai', 'file_xep_loai',
                'so_quyet_dinh_ldtt', 'file_ldtt',
                'so_quyet_dinh_cstd', 'file_cstd',
                'so_quyet_dinh_bk_ubnd', 'file_bk_ubnd',
                'so_quyet_dinh_bk_ttcp', 'file_bk_ttcp',
            ]);
        });
    }
};
