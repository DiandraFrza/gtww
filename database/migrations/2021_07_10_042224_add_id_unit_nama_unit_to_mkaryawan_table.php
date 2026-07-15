<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIdUnitNamaUnitToMkaryawanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('m_karyawan', function (Blueprint $table) {
            $table->integer('id_unit')->after('id');
            $table->string('nama_unit', 128)->after('id_unit');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('m_karyawan', function (Blueprint $table) {
            //
        });
    }
}
