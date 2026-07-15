<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMperusahaanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('m_perusahaan', function (Blueprint $table) {
            $table->id();
            $table->string('logo',50);
            $table->string('nama',100);
            $table->string('alamat',100);
            $table->string('kota',15);
            $table->string('telp',20);
            $table->string('email',50);
            $table->string('website',50);
            $table->string('direktur',50);
            $table->char('status',1);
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
        Schema::dropIfExists('m_perusahaan');
    }
}
