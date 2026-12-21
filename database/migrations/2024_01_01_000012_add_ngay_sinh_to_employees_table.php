<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * File theo dõi thi đua của bệnh viện có cột "NGÀY THÁNG NĂM SINH" — thêm cột này
 * vào hồ sơ nhân viên để import giữ được đầy đủ thông tin.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->date('ngay_sinh')->nullable()->after('ho_ten');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('ngay_sinh');
        });
    }
};
