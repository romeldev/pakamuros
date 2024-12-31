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
            $table->unsignedInteger('IdAtencion');
            $table->unsignedInteger('IdServicio');
            $table->unsignedInteger('IdPaciente');
            $table->unsignedInteger('IdTipoDoc');
            $table->string('NroDoc',12);
            $table->unsignedInteger('IdTipoEdad');
            $table->unsignedInteger('Edad');
            $table->date('Fecha');
            $table->string('Hora',5);
            $table->unsignedInteger('TipoRepresentante');
            $table->unsignedInteger('IdTipoDocRepresentante')->nullable();
            $table->string('NroDocRepresentante',12)->nullable();
            $table->string('ApellidosNombreRepresentante')->nullable();
            
            $table->boolean('Autorizado')->default(false);
            $table->boolean('Video')->default(false);
            $table->boolean('Audio')->default(false);
            $table->boolean('Foto')->default(false);

            $table->unsignedInteger('TipoRepresentanteRev')->nullable();
            $table->unsignedInteger('IdTipoDocRepresentanteRev')->nullable();
            $table->string('NroDocRepresentanteRev',12)->nullable();
            $table->string('ApellidosNombreRepresentanteRev')->nullable();

            $table->unsignedInteger('IdUsuario');
            $table->unsignedInteger('IdUsuarioModifica')->nullable();
            $table->dateTime('FechaRegistro');
            $table->dateTime('FechaModifica')->nullable();

            $table->unsignedInteger('IdUsuarioRev')->nullable();
            $table->date('FechaRev')->nullable();
            $table->string('HoraRev',5)->nullable();

            $table->index('IdAtencion');
            $table->index('IdPaciente');
        });
    }


    public function down()
    {
        Schema::dropIfExists('DcConsentimientos');
    }
}
