<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('annual_records', function (Blueprint $table) {
            $table->string('so_quyet_dinh', 100)->nullable()->after('ghi_chu');
            $table->string('file_dinh_kem', 255)->nullable()->after('so_quyet_dinh');
        });
    }

    public function down(): void
    {
        Schema::table('annual_records', function (Blueprint $table) {
            $table->dropColumn(['so_quyet_dinh', 'file_dinh_kem']);
        });
    }
};
