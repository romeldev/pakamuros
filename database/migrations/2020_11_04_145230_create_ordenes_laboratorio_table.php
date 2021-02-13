<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdenesLaboratorioTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('OrdenesLaboratorio', function (Blueprint $table) {
            $table->bigIncrements('IdOrdenLaboratorio');
            $table->string('TipoReferencia')->nullable();
            $table->string('CodigoReferencia')->nullable();
            $table->string('Estado')->default('Pendiente');
            //Pendiente,Registo parcial, Completado
            $table->dateTime('FechaCreacion',0)->useCurrent();
            $table->integer('IdPaciente');
            $table->integer('NroHistoriaClinica');
            $table->string('NroDocumento');
            $table->string('ApellidosNombres');
            $table->string('DireccionDomicilio');
            $table->string('Sexo');
            $table->string('Edad')->nullable();
            $table->string('IdDiagnostico')->nullable();
            $table->string('DescripcionDiagnostico')->nullable();
            $table->string('CodigoCIE10')->nullable();
            $table->integer('IdMedicoTratante')->nullable();
            $table->string('DescripcionMedicoTratante')->nullable();
            $table->integer('IdTomaMuestra')->nullable();
            $table->integer('IdBioquimicaInmunologia')->nullable();
            $table->integer('IdHematologiaInmunologiaEco')->nullable();
            $table->boolean('TriajeCOVID');
            $table->integer('IdTipoSeguro');
            $table->string('TipoSeguro');
            $table->string('CodigoSeguro')->nullable();
            $table->integer('IdProcedencia');
            $table->string('DescripcionProcedencia');
            $table->integer('IdServicio');
            $table->string('DescripcionServicio');
            $table->string('Cama')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('OrdenesLaboratorio');
    }
}
