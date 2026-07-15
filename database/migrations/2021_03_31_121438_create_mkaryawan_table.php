<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMkaryawanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('m_karyawan', function (Blueprint $table) {
            $table->id();
            $table->string('nip',25);
            $table->string('nik',25);
            $table->string('nama',50);
            $table->string('alamat',100);
            $table->string('telp',20);
            $table->string('email',30);
            $table->string('jabatan',20);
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
        Schema::dropIfExists('m_karyawan');
    }
}
