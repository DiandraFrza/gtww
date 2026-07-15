<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMJenisbarangTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('m_jenisbarang', function (Blueprint $table) {
            $table->id();
            $table->string('nama_jenis', 128);
            $table->string('keterangan', 512);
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
        Schema::dropIfExists('m_jenisbarang');
    }
}
