<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHisProcedimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('HisProcedimientos', function (Blueprint $table) {
            $table->increments('Id');
            $table->unsignedInteger('IdHis');
            $table->string('Codigo',20);
            $table->unsignedBigInteger('IdSubclasificacionDx');
            $table->string('TipoDx',5);
            $table->integer('Orden');
            $table->unsignedBigInteger('IdHisLab')->nullable();
            $table->unsignedBigInteger('IdHisLab2')->nullable();
            $table->unsignedBigInteger('IdHisLab3')->nullable();

            $table->foreign('IdHis')->references('Id')->on('HisAtenciones')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('HisProcedimientos');
    }
}
