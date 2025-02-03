<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfKardexTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfKardex', function (Blueprint $table) {
            $table->id('IdKardex');
            $table->unsignedBigInteger('IdAtencion');
            $table->unsignedBigInteger('IdEmpleado');
            $table->unsignedBigInteger('IdServicio');
            $table->integer('Secuencia');
            //
            $table->string('Piso')->nullable();
            $table->integer('Edad')->nullable();
            $table->unsignedBigInteger('IdTipoEdad')->nullable();
            $table->string('Peso')->nullable();
            $table->unsignedInteger('IdFuenteFinanciamiento');
            $table->unsignedInteger('IdTipoFinanciamiento');
            $table->string('CodigoAsegurado')->nullable();
            $table->longText('DiagnosticosEnf')->nullable();
            $table->foreignId('IdGradoDependencia')->nullable()->references('IdGradoDependencia')->on('EnfKardexGradosDependencia');
            $table->longText('Alergias')->nullable();
            //
            $table->dateTime('FechaRegistro')->useCurrent();
            $table->dateTime('FechaApertura');
            $table->dateTime('FechaCierre')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('EnfKardex');
    }
}
