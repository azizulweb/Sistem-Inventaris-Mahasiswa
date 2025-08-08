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
        Schema::table('pengembalians', function (Blueprint $table) {
            $table->string('kode_pengembalian')->nullable()->after('id');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('pengembalians', function (Blueprint $table) {
            $table->dropColumn('kode_pengembalian');
        });
    }
};
