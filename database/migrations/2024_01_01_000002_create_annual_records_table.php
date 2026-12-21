<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('annual_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('nam');

            // --- Nhập tay ---
            $table->enum('xep_loai', [
                'khong_hoan_thanh', 'hoan_thanh', 'hoan_thanh_tot', 'hoan_thanh_xuat_sac',
            ])->nullable();
            $table->boolean('co_de_tai_sang_kien')->default(false);
            $table->boolean('giay_khen_khac')->default(false); // trường hợp đặc biệt, nhập tay thêm

            // --- Tự động tính (Service EmulationEvaluator) ---
            $table->boolean('lao_dong_tien_tien')->default(false);
            $table->boolean('giay_khen')->default(false);
            $table->boolean('chien_si_thi_dua')->default(false);
            $table->boolean('de_xuat_bang_khen')->default(false); // "nháy đỏ" đề xuất Bằng khen UBND

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['employee_id', 'nam']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('annual_records');
    }
};
