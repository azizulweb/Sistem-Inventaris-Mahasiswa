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
        Schema::table('data_barangs', function (Blueprint $table) {
            // Cek apakah kolom user_id ada sebelum dihapus
            if (Schema::hasColumn('data_barangs', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }

            // Cek apakah organisasi_id belum ada sebelum ditambahkan
            if (!Schema::hasColumn('data_barangs', 'organisasi_id')) {
                $table->unsignedBigInteger('organisasi_id')->after('id');
                $table->foreign('organisasi_id')->references('id')->on('organisasis')->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
        Schema::table('data_barangs', function (Blueprint $table) {
            if (Schema::hasColumn('data_barangs', 'organisasi_id')) {
                $table->dropForeign(['organisasi_id']);
                $table->dropColumn('organisasi_id');
            }

            if (!Schema::hasColumn('data_barangs', 'user_id')) {
                $table->unsignedBigInteger('user_id');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            }
        });
    }
};
