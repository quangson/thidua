<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('annual_records', function (Blueprint $table) {
            if (!Schema::hasColumn('annual_records', 'so_quyet_dinh_sang_kien')) {
                $table->string('so_quyet_dinh_sang_kien', 100)->nullable()->after('so_sang_kien');
            }
            if (!Schema::hasColumn('annual_records', 'file_sang_kien')) {
                $table->string('file_sang_kien', 255)->nullable()->after('so_quyet_dinh_sang_kien');
            }
            if (!Schema::hasColumn('annual_records', 'so_quyet_dinh_thi_dua_co_so')) {
                $table->string('so_quyet_dinh_thi_dua_co_so', 100)->nullable()->after('chien_si_thi_dua');
            }
            if (!Schema::hasColumn('annual_records', 'file_thi_dua_co_so')) {
                $table->string('file_thi_dua_co_so', 255)->nullable()->after('so_quyet_dinh_thi_dua_co_so');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('annual_records', function (Blueprint $table) {
            $table->dropColumn([
                'so_quyet_dinh_sang_kien',
                'file_sang_kien',
                'so_quyet_dinh_thi_dua_co_so',
                'file_thi_dua_co_so',
            ]);
        });
    }
};
