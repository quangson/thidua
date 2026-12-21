<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emulation_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('annual_record_id')->constrained()->cascadeOnDelete();
            $table->json('truoc')->nullable();
            $table->json('sau')->nullable();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emulation_logs');
    }
};
