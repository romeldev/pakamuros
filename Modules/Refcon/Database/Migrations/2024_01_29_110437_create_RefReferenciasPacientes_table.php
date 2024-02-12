<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefReferenciasPacientesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefReferenciasPacientes', function (Blueprint $table) {
            $table->id('IdReferenciaPaciente');
            $table->foreignId('IdReferencia')->constrained('RefReferencias', 'IdReferencia')->onDelete('cascade');
            $table->foreignId('IdPaciente')->nullable();
            $table->foreignId('IdTipoDocumento')->constrainted('RefTiposDocumento', 'IdTipoDocumento');
            $table->string('NroDocumento');
            $table->string('NroHistoria');
            $table->string('ApellidoMaterno')->nullable();
            $table->string('ApellidoPaterno');
            $table->string('Nombres');
            $table->foreignId('IdTipoSexo')->constrained('RefTiposSexo', 'IdTipoSexo');
            $table->string('FechaNacimiento');
            $table->string('Direccion');
            $table->foreignId('IdDistritoActual')->nullbale();
            $table->foreignId('IdDistritoReniec');
            $table->string('Celular')->nullable();
            $table->foreignId('IdSiaSis')->nullable();
            $table->foreignId('IdFinanciador')->constrained('RefFinanciadores', 'IdFinanciador');
            $table->foreignId('IdTipoSeguro')->nullable()->constrained('RefTiposSeguro', 'IdTipoSeguro');
            $table->string('NroSeguro')->nullable();
            $table->datetime('FechaVencimiento')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RefReferenciasPacientes');
    }
}
