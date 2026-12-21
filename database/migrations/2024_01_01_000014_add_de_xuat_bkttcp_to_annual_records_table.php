<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('annual_records', function (Blueprint $table) {
            $table->boolean('de_xuat_bkttcp')->default(false)->after('bang_khen_chinh_phu');
        });
    }

    public function down(): void
    {
        Schema::table('annual_records', function (Blueprint $table) {
            $table->dropColumn('de_xuat_bkttcp');
        });
    }
};
