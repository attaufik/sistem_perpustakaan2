<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('transactions', 'tanggal_pinjam')) {
                $table->dateTime('tanggal_pinjam')->nullable()->after('book_id');
            }
            if (!Schema::hasColumn('transactions', 'tanggal_kembali')) {
                $table->dateTime('tanggal_kembali')->nullable()->after('tanggal_pinjam');
            }
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['tanggal_pinjam', 'tanggal_kembali']);
        });
    }
};
