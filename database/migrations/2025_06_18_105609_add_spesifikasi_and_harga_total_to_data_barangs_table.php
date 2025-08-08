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
            $table->text('spesifikasi')->nullable()->after('gambar');
            $table->decimal('harga_total', 20, 2)->default(0)->after('harga_satuan');
        });
    }

    public function down(): void
    {
        Schema::table('data_barangs', function (Blueprint $table) {
            $table->dropColumn(['spesifikasi', 'harga_total']);
        });
    }
};
