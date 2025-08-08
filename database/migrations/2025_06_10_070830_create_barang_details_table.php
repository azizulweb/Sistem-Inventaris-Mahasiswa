<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('barang_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barang_id')->constrained('data_barangs')->onDelete('cascade');
            $table->enum('kondisi', ['aman', 'rusak', 'hilang'])->default('aman');
            $table->enum('status', ['Tersedia', 'Dipinjam'])->default('Tersedia');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('barang_details');
    }
};
