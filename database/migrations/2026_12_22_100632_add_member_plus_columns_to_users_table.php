<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'is_member_plus')) {
                $table->boolean('is_member_plus')->default(false)->after('email');
            }
            if (!Schema::hasColumn('users', 'member_plus_until')) {
                $table->dateTime('member_plus_until')->nullable()->after('is_member_plus');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_member_plus', 'member_plus_until']);
        });
    }
};