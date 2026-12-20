<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropForeign('fk_books_publisher');
            $table->integer('publisher_id')->nullable()->change();
            $table->foreign('publisher_id', 'fk_books_publisher')
                ->references('id')
                ->on('publisher')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropForeign('fk_books_publisher');
            $table->integer('publisher_id')->nullable(false)->change();
            $table->foreign('publisher_id', 'fk_books_publisher')
                ->references('id')
                ->on('publisher')
                ->cascadeOnDelete();
        });
    }
};