<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMelektroTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('m_elektro', function (Blueprint $table) {
            $table->id();
            $table->string('nama',128);
            $table->string('tarif',20);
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
        Schema::dropIfExists('m_elektro');
    }
}
