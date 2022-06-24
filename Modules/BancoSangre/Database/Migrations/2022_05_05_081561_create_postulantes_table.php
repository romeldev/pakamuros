<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePostulantesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_postulantes', function (Blueprint $table) {
            $table->id();
            $table->boolean('no_apto_perm')->default(false);
            $table->string('lugar_trabajo', 250)->nullable();

            $table->string('ApellidoPaterno');
            $table->string('ApellidoMaterno');
            $table->string('PrimerNombre');
            $table->string('SegundoNombre');
            $table->string('TercerNombre');
            $table->date('FechaNacimiento');
            $table->string('NroDocumento');
            $table->string('Telefono');
            $table->string('DireccionDomicilio');
            $table->unsignedInteger('IdTipoSexo');
            $table->unsignedInteger('IdProcedencia');
            $table->unsignedInteger('IdGradoInstruccion');
            $table->unsignedInteger('IdEstadoCivil');
            $table->unsignedInteger('IdDocIdentidad');
            $table->unsignedInteger('IdTipoOcupacion');
            $table->unsignedInteger('IdCentroPobladoNacimiento');
            $table->unsignedInteger('IdCentroPobladoDomicilio');
            $table->unsignedInteger('IdCentroPobladoProcedencia');
            $table->unsignedInteger('IdPaisDomicilio');
            $table->unsignedInteger('IdPaisProcedencia');
            $table->unsignedInteger('IdPaisNacimiento');
            $table->unsignedInteger('IdDistritoProcedencia');
            $table->unsignedInteger('IdDistritoDomicilio');
            $table->unsignedInteger('IdDistritoNacimiento');
            $table->unsignedInteger('IdEtnia');
            $table->foreignId('gruposanguineo_id')->constrained('bs_grupos_sanguineos');
            $table->string('FactorRh')->nullable();
            $table->string('Email')->nullable();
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
        Schema::dropIfExists('bs_postulantes');
    }
}
