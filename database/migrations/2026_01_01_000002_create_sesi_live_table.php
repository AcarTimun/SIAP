<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sesi_live', function (Blueprint $table) {
            $table->id('id_sesi');
            $table->date('tanggal');
            $table->unsignedInteger('urutan_sesi');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->enum('status', ['aktif', 'selesai'])->default('aktif');
            $table->decimal('total_penjualan', 15, 2)->default(0);
            $table->timestamps();

            $table->unique(['tanggal', 'urutan_sesi']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesi_live');
    }
};
