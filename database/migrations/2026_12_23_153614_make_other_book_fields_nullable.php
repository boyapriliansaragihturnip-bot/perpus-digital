<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            // Tahun Terbit (Opsional)
            if (Schema::hasColumn('books', 'publication_year')) {
                $table->year('publication_year')->nullable()->change();
            }

            // Jumlah Halaman (Opsional)
            if (Schema::hasColumn('books', 'pages')) {
                $table->integer('pages')->nullable()->change();
            }
            if (Schema::hasColumn('books', 'jumlah_halaman')) {
                $table->integer('jumlah_halaman')->nullable()->change();
            }

            // Nomor ISBN (Opsional)
            if (Schema::hasColumn('books', 'isbn')) {
                $table->string('isbn')->nullable()->change();
            }

            // Edisi / Cetakan (Opsional)
            if (Schema::hasColumn('books', 'edition')) {
                $table->string('edition')->nullable()->change();
            }

            // Sinopsis / Deskripsi (Opsional)
            if (Schema::hasColumn('books', 'description')) {
                $table->text('description')->nullable()->change();
            }

            // Sampul Buku (Opsional)
            if (Schema::hasColumn('books', 'cover_image')) {
                $table->string('cover_image')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (Schema::hasColumn('books', 'publication_year')) {
                $table->year('publication_year')->nullable(false)->change();
            }
            if (Schema::hasColumn('books', 'pages')) {
                $table->integer('pages')->nullable(false)->change();
            }
            if (Schema::hasColumn('books', 'jumlah_halaman')) {
                $table->integer('jumlah_halaman')->nullable(false)->change();
            }
            if (Schema::hasColumn('books', 'isbn')) {
                $table->string('isbn')->nullable(false)->change();
            }
            if (Schema::hasColumn('books', 'edition')) {
                $table->string('edition')->nullable(false)->change();
            }
            if (Schema::hasColumn('books', 'description')) {
                $table->text('description')->nullable(false)->change();
            }
            if (Schema::hasColumn('books', 'cover_image')) {
                $table->string('cover_image')->nullable(false)->change();
            }
        });
    }
};