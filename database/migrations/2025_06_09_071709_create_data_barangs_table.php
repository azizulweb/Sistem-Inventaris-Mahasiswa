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
        Schema::create('data_barangs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang');
            $table->string('gambar')->nullable(); // path gambar barang
            $table->unsignedBigInteger('organisasi_id');
            $table->integer('quantity');
            $table->string('satuan'); // contoh: Pcs dan Unit
            $table->decimal('harga_satuan', 15, 2); // harga satuan, format desimal
            $table->timestamps();

           $table->foreign('organisasi_id')->references('id')->on('organisasis')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_barangs');
    }
};
