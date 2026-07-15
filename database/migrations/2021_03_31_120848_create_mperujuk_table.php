<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMperujukTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('m_perujuk', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('id_jenis',false);
            $table->string('nama',128);
            $table->string('pic',50);
            $table->string('telp',20);
            $table->string('email',50);
            $table->string('alamat',128);
            $table->string('keterangan',128);
            $table->string('marketing',50);
            $table->integer('persen_umum',false);
            $table->integer('persen_khusus', false);
            $table->integer('persen_marketing', false);
            $table->char('status',1);
            $table->dateTime('tanggal_update');
            $table->string('user_update',50);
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
        Schema::dropIfExists('m_perujuk');
    }
}
