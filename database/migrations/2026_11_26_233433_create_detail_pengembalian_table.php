<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_pengembalian', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('pengembalian_id')->comment('FK ke tabel pengembalian');
            $table->integer('detail_peminjaman_id')->comment('FK ke item detail peminjaman');
            $table->integer('exemplar_id')->comment('FK ke tabel exemplar_book');
            $table->enum('kondisi_kembali', ['dikembalikan baik', 'dikembalikan rusak', 'dinyatakan hilang', '']);
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrent()->useCurrentOnUpdate();
            $table->softDeletes();

            $table->unique(['pengembalian_id', 'detail_peminjaman_id'], 'uq_detail_pengembalian');
            $table->index('exemplar_id', 'fk_detail_ret_exemplar');

            $table->foreign('pengembalian_id', 'fk_detail_ret_pengembalian')
                  ->references('id')->on('pengembalian')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            $table->foreign('detail_peminjaman_id', 'fk_detail_ret_peminjaman')
                  ->references('id')->on('detail_peminjaman')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pengembalian');
    }
};