<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFuasProcedimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('fuas_procedimientos', function (Blueprint $table) {
            $table->foreignId('IdFua')->constrained('fuas', 'IdFua');
            $table->string('Codigo');
            $table->integer('CantidadPrescrita');
            $table->integer('CantidadEjecutada')->nullable();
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
        Schema::connection('sispro')->dropIfExists('fuas_procedimientos');
    }
}
