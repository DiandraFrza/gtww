<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMVendorTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('m_vendor', function (Blueprint $table) {
            $table->engine = 'MyISAM';
            $table->id();
            $table->string('kode', 128);
            $table->string('nama_vendor', 512);
            $table->string('npwp', 128);
            $table->string('alamat', 512);
            $table->string('no_telp', 128);
            $table->string('email', 512);
            $table->string('website', 512);
            $table->string('nomor_kontrak', 512);
            $table->string('jenis_kontrak', 512);
            $table->string('nama_pic', 512);
            $table->string('telp_pic', 512);
            $table->string('email_pic', 512);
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
        Schema::dropIfExists('m_vendor');
    }
}
