<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDetallesAQuirurgicosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('DetallesAQuirurgicos', function (Blueprint $table) {
            $table->id('IdDetalleQuirurgico');
            $table->foreignId('IdPacienteAntecedente')->nullable();
             $table->foreignId('IdPaciente')->nullable();
            $table->foreignId('IdAtencion')->nullable();
            $table->foreignId('IdEmpleado')->nullable();
            $table->foreignId('IdTipoAntecedente')->nullable();
             $table->unsignedBigInteger('Codigo')->nullable();
            $table->foreignId('IdProducto')->nullable();//procedimientos
            $table->foreignId('IdDiagnostico')->nullable();//procedimientos
            $table->string('Tipo')->nullable();//procedimientos
            $table->string('Descripcion')->nullable();
           $table->foreignId('IdNivelImpacto')->nullable();
            $table->string('Documento')->nullable();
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
        Schema::dropIfExists('DetallesAQuirurgicos');
    }
}
