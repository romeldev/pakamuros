<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEmIngresosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('em_ingresos', function (Blueprint $table) {
            $table->id('IdIngreso');
            $table->foreignId('IdServicioTriaje')->nullable();
            $table->foreignId('IdOrigenAtencion')->nullable();

            // PACIENTE
            $table->foreignId('IdSiaSis')->nullable();
            $table->foreignId('IdDocIdentidad')->nullable();
            $table->string('NroDocumento')->nullable();
            $table->string('ApellidoPaterno')->nullable();
            $table->string('ApellidoMaterno')->nullable();
            $table->string('Nombres')->nullable();
            $table->foreignId('IdTipoEdad')->nullable();
            $table->integer('Edad')->nullable();
            $table->foreignId('IdTipoSexo')->nullable();
            $table->string('FechaNacimiento')->nullable();
            $table->string('Telefono')->nullable();
            $table->string('AcompanianteParentesco')->nullable();
            $table->string('AcompanianteNombre')->nullable();

            $table->foreignId('IdAtencion')->nullable();
            $table->foreignId('IdUsuario')->nullable();
            $table->datetime('FechaIngreso')->nullable();
            $table->datetime('FechaCreacion')->nullable();
            $table->datetime('FechaEdicion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('em_ingresos');
    }
}
