<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMBarangTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('m_barang', function (Blueprint $table) {
            $table->id();
            $table->integer('id_jenis');
            $table->string('kode', 20);
            $table->string('nama_barang', 128);
            $table->string('merk', 256);
            $table->string('spesifikasi', 512);
            $table->string('satuan_beli', 64);
            $table->double('konversi');
            $table->string('satuan_pakai', 64);
            $table->double('harga_satuan');
            $table->double('ppn');
            $table->char('status', 1);
            $table->datetime('tanggal_update');
            $table->string('user_update', 50);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('m_barang');
    }
}
