<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('denda', function (Blueprint $table) {
            $table->decimal('selisih_dana', 12, 2)->default(0)->after('jumlah_dibayar');
            $table->enum('status_dana', ['normal', 'kelebihan', 'kekurangan'])
                  ->default('normal')->after('selisih_dana');
            $table->boolean('dana_diselesaikan')->default(true)->after('status_dana');
            $table->text('catatan_koreksi')->nullable()->after('dana_diselesaikan');
            $table->unsignedBigInteger('dikoreksi_oleh')->nullable()->after('catatan_koreksi');
            $table->timestamp('dikoreksi_at')->nullable()->after('dikoreksi_oleh');
        });
    }

    public function down(): void
    {
        Schema::table('denda', function (Blueprint $table) {
            $table->dropColumn([
                'selisih_dana',
                'status_dana',
                'dana_diselesaikan',
                'catatan_koreksi',
                'dikoreksi_oleh',
                'dikoreksi_at',
            ]);
        });
    }
};