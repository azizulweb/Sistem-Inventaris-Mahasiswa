<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kategoris', function (Blueprint $table) {
            $table->id();
             $table->string('nama_kategori'); // BEM, Himpunan, UKM
            $table->timestamps();
        });

        // Seed data default
        DB::table('kategoris')->insert([
            ['nama_kategori' => 'BEM'],
            ['nama_kategori' => 'Himpunan'],
            ['nama_kategori' => 'UKM'],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kategoris');
    }
};
