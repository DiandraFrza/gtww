<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnDokterTokTarifPaketTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('h_tarif_paket', function (Blueprint $table) {
            $table->bigInteger('id_dokter_ekg')->after('id_dokter_elektromedis');
            $table->bigInteger('id_dokter_audiometri')->after('id_dokter_ekg');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
