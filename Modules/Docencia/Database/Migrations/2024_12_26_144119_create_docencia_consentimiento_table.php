<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocenciaConsentimientoTable extends Migration
{

    public function up()
    {
        Schema::create('DcConsentimientos', function (Blueprint $table) {
            $table->increments('IdConsentimiento');
            $table->unsignedBigInteger('IdAtencion');
            $table->unsignedBigInteger('IdPaciente');
            $table->unsignedInteger('IdTipoEdad');
            $table->unsignedInteger('Edad');
            $table->date('Fecha');
            $table->string('Hora',5);
            $table->unsignedBigInteger('IdRepresentante');
            
            $table->boolean('Autorizacion')->default(false);
            $table->boolean('Video')->default(false);
            $table->boolean('Audio')->default(false);
            $table->boolean('Foto')->default(false);

            $table->unsignedBigInteger('IdUsuario');
            $table->unsignedBigInteger('IdUsuarioModifica');
            $table->dateTime('FechaRegistro');
            $table->dateTime('FechaModifica');

            $table->index('IdAtencion');
            $table->index('IdPaciente');
        });
    }


    public function down()
    {
        Schema::dropIfExists('DcConsentimientos');
    }
}
