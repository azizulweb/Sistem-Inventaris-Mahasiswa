<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('pengajuan_barang', function (Blueprint $table) {
            $table->id('id_pengajuan');
            $table->unsignedBigInteger('user_id'); // Ganti dari id_organisasi ke user_id
            $table->string('nama_barang');
            $table->string('gambar')->nullable();
            $table->text('spesifikasi');
            $table->integer('quantity');
            $table->string('satuan');
            $table->decimal('harga_satuan', 12, 2);
            $table->decimal('harga_total', 12, 2);
            $table->enum('status', ['pending', 'approved', 'cancelled'])->default('pending');
            $table->timestamps();

            // Foreign key mengarah ke users
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_barang');
    }
};
