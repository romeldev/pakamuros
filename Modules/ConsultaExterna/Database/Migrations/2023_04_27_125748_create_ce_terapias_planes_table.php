<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCeTerapiasPlanesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ce_terapias_planes', function (Blueprint $table) {
            $table->id('IdPlan');
            $table->foreignId('IdAtencion');
            $table->foreignId('IdServicio');
            $table->foreignId('IdMedico');
            $table->datetime('Fecha');
            $table->integer('Estado');
            $table->text('Indicaciones')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ce_terapias_planes');
    }
}
