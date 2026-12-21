<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('annual_record_id')->constrained()->cascadeOnDelete();
            $table->string('ten_de_tai');
            $table->enum('loai', ['de_tai', 'sang_kien'])->default('sang_kien');
            $table->string('file_minh_chung')->nullable(); // chuẩn bị sẵn cho giai đoạn 2 (upload minh chứng)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};
