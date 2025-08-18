<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDetallesAObstetricosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('DetallesAObstetricos', function (Blueprint $table) {
            $table->id('IdDetalleObstetrico');
            $table->foreignId('IdPacienteAntecedente')->nullable();
             $table->foreignId('IdPaciente')->nullable();
            $table->foreignId('IdAtencion')->nullable();
            $table->foreignId('IdEmpleado')->nullable();
            $table->foreignId('IdTipoAntecedente')->nullable();
             $table->unsignedBigInteger('Codigo')->nullable();
            $table->datetime('FUR')->nullable();
            $table->integer('Gestaciones')->nullable();
            $table->integer('Parto')->nullable();
            $table->integer('Preterminos')->nullable();
            $table->integer('Abortos')->nullable();
            $table->integer('HijosVivos')->nullable();
            $table->decimal('Resultado', 8, 2)->nullable();
            $table->foreignId('IdEstado')->nullable();
            $table->datetime('FechaCreacion')->nullable();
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
        Schema::dropIfExists('DetallesAObstetricos');
    }
}
