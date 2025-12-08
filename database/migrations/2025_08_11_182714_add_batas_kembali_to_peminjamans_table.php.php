<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Pastikan nama tabel sesuai: 'peminjamans' (plural)
        if (Schema::hasTable('peminjamans')) {
            Schema::table('peminjamans', function (Blueprint $table) {
                // Hanya tambahkan jika kolom belum ada (mencegah error saat migrate ulang)
                if (!Schema::hasColumn('peminjamans', 'batas_kembali')) {
                    // letakkan after('tanggal_pinjam') — lebih aman dibanding after('tanggal_kembali')
                    $table->date('batas_kembali')->nullable()->after('tanggal_pinjam');
                }
            });
        }
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('peminjamans')) {
            Schema::table('peminjamans', function (Blueprint $table) {
                if (Schema::hasColumn('peminjamans', 'batas_kembali')) {
                    $table->dropColumn('batas_kembali');
                }
            });
        }
    }
};
