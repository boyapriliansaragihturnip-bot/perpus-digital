<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rak_book', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('kode_rak', 50)->unique('kode_rak')->comment('Kode unik rak, misal: RAK-A01');
            $table->string('nama_rak', 100)->comment('Nama rak, misal: Rak Komputer & Teknologi');
            $table->string('lokasi', 100)->nullable()->comment('Posisi fisik, misal: Lantai 2 - Ruang Utama');
            $table->text('keterangan')->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrent()->useCurrentOnUpdate();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rak_book');
    }
};