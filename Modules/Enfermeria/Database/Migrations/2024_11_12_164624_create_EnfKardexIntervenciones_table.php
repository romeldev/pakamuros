<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfKardexIntervencionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfKardexIntervenciones', function (Blueprint $table) {
            $table->id('IdIntervencion');
            $table->foreignId('IdKardex')->references('IdKardex')->on('EnfKardex');
            $table->foreignId('IdTipo')->references('IdTipoIntervencion')->on('EnfKardexTiposIntervenciones');
            $table->unsignedBigInteger('IdTipoFinanciamiento');
            $table->unsignedBigInteger('IdProducto')->nullable();
            $table->unsignedBigInteger('IdFrecuencia');
            $table->string('FrecuenciaPersonalizada')->nullable();
            $table->longText('Resultado')->nullable();
            $table->longText('Observaciones')->nullable();

            $table->unsignedBigInteger('IdEmpleado');
            $table->dateTime('FechaHoraRegistro')->useCurrent();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('EnfKardexIntervenciones');
    }
}
