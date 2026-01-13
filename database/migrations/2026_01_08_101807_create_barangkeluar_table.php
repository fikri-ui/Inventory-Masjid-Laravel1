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
    Schema::create('barang_keluar', function (Blueprint $table) {
            $table->bigIncrements('keluar_id');
            $table->unsignedBigInteger('barang_id');
            $table->integer('jumlah');
            $table->string('keterangan', 100)->nullable();
            $table->date('tanggal');
            $table->timestamps();

            $table->foreign('barang_id')
                  ->references('barang_id')
                  ->on('barang')
                  ->onUpdate('cascade')
                  ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barangkeluar');
    }
};
