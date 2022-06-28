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
            $table->string('Nombres');
            $table->date('FechaNacimiento');
            $table->string('NroDocumento');
            $table->string('Telefono');
            $table->string('DireccionDomicilio');
            $table->unsignedInteger('IdTipoSexo');
            $table->unsignedInteger('IdEstadoCivil');
            $table->unsignedInteger('IdDocIdentidad');
            $table->unsignedInteger('IdTipoOcupacion');
            $table->unsignedInteger('IdPaisDomicilio');
            $table->unsignedInteger('IdDepartamentoDomicilio');
            $table->unsignedInteger('IdProvinciaDomicilio');
            $table->unsignedInteger('IdDistritoDomicilio');
            $table->unsignedInteger('IdCentroPobladoDomicilio');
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
