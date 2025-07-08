<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateObsSignosVitalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ObsSignosVitales', function (Blueprint $table) {
            $table->id('IdSignoVital');
            $table->foreignId('IdAtencion')->nullable();
            $table->string('Presion')->nullable();
            $table->string('Temp')->nullable();
            $table->string('Peso')->nullable();
            $table->string('Talla')->nullable();
            $table->string('Pulso')->nullable();
            $table->string('Sato2')->nullable();
            $table->string('Fc')->nullable();
            $table->string('Fr')->nullable();
            $table->foreignId('IdUsuario')->nullable();
            $table->datetime('Fecha');
            $table->datetime('FechaCreacion');
            $table->foreignId('IdEstanciaHospitalaria')->nullable();
            $table->string('Pab',7)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ObsSignosVitales');
    }
}
