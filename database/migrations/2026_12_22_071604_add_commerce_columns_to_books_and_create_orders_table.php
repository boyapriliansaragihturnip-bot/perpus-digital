<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (!Schema::hasColumn('books', 'is_borrowable')) {
                $table->boolean('is_borrowable')->default(true);
            }
            if (!Schema::hasColumn('books', 'is_sellable')) {
                $table->boolean('is_sellable')->default(false);
            }
            if (!Schema::hasColumn('books', 'license_type')) {
                // Contoh: public_domain, publisher_loan, commercial_sale, open_access
                $table->string('license_type')->default('open_access');
            }
            if (!Schema::hasColumn('books', 'price_ebook')) {
                $table->unsignedInteger('price_ebook')->default(0);
            }
            if (!Schema::hasColumn('books', 'price_print')) {
                $table->unsignedInteger('price_print')->default(0);
            }
            if (!Schema::hasColumn('books', 'preview_url')) {
                $table->string('preview_url')->nullable();
            }
        });

        // Hapus dulu jika tabel orders sempat terbuat setengah jadi saat migrasi gagal
        Schema::dropIfExists('orders');

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code')->unique();

            // Disesuaikan dengan users.id yang bertipe INT (signed)
            $table->integer('user_id');
            $table->foreign('user_id')
                ->references('id')->on('users')
                ->cascadeOnDelete();

            // Disesuaikan dengan books.id (INT signed)
            $table->integer('book_id')->nullable();
            $table->foreign('book_id')
                ->references('id')->on('books')
                ->nullOnDelete();

            $table->enum('order_type', ['ebook', 'print', 'bundle_membership']);
            $table->string('customer_phone'); // nomor WA anggota
            $table->unsignedInteger('amount');
            $table->enum('payment_status', ['pending', 'paid', 'failed', 'expired'])->default('pending');
            $table->string('snap_token')->nullable();
            $table->boolean('wa_sent')->default(false);
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};