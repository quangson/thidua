<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('annual_records', function (Blueprint $table) {
            // Ghi chú tự động: cần thêm gì để đạt danh hiệu, hoặc đã đủ điều kiện đề xuất Bằng khen
            $table->text('ghi_chu')->nullable()->after('de_xuat_bang_khen');
        });
    }

    public function down(): void
    {
        Schema::table('annual_records', function (Blueprint $table) {
            $table->dropColumn('ghi_chu');
        });
    }
};
