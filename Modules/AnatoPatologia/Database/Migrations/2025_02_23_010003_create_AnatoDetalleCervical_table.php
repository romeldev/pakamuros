<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateAnatoDetalleCervicalTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('AnatoDetalleCervical', function (Blueprint $table) {
            $table->id('IdAnatoDetalleCervical');
            $table->unsignedBigInteger('IdSolicitud')->nullable();
            $table->date('UltimaRegla')->nullable();
            $table->integer('Embarazada')->nullable();
            $table->integer('UsaAnti')->nullable();
            $table->string('NombreAnti')->nullable();
            $table->string('Sintomas')->nullable();

            $table->integer('Colposcopia')->nullable();
            $table->date('FechaColposcopia')->nullable();
            $table->integer('ResulColposcopia')->nullable();
            $table->string('Hallazgos')->nullable();

            $table->foreign('IdSolicitud')->references('IdSolicitud')->on('AnatoSolicitudes')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('AnatoDetalleCervical');
    }
}
