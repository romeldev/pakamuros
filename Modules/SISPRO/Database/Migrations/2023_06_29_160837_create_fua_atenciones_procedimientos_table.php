<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFuaAtencionesProcedimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('fua_atenciones_procedimientos', function (Blueprint $table) {
            $table->foreignId('IdFuaAtencion')->constrained('fua_atenciones', 'IdFuaAtencion');
            $table->string('Codigo');
            $table->integer('CantidadPrescrita');
            $table->integer('CantidadEjecutada');
            $table->decimal('PrecioUnitario');
            $table->integer('NumeroDx')->nullable();
            $table->string('CodigoDx');

            $table->string('CodigoCPMS')->nullable();
            $table->string('Resultado')->nullable();
            $table->foreignId('IdTipoDocProf')->nullable();
            $table->string('NroDocProf')->nullable();

            $table->string('IdTipoPersonal', 2)->nullable();
            $table->string('IdEspecialidad', 4)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('fua_atenciones_procedimientos');
    }
}
