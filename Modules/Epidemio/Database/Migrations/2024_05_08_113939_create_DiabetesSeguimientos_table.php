<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDiabetesSeguimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('DiabetesSeguimientos', function (Blueprint $table) {
            $table->id('IdSeguimiento');
            $table->boolean('EsControl')->default(true);
            $table->string('EESS');
            $table->unsignedBigInteger('IdPaciente');
            $table->unsignedBigInteger('IdDistrito');
            $table->unsignedBigInteger('IdCuentaAtencion');
            $table->unsignedMediumInteger('Edad');
            $table->string('TelefonoAcompanante')->nullable();
            $table->unsignedTinyInteger('IdGradoInstruccion');
            $table->unsignedTinyInteger('Asegurado');
            $table->unsignedSmallInteger('IdTipoSeguro')->nullable();
            $table->string('OtroSeguro')->nullable();
            $table->boolean('Enviado')->default(false);
            $table->dateTime('FechaEnvio', 0)->nullable();
            $table->text('HashResponse')->nullable();
            $table->longText('ApiResponse')->nullable();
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
        Schema::dropIfExists('DiabetesSeguimientos');
    }
}
