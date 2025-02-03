<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfKardexMedicamentosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfKardexMedicamentos', function (Blueprint $table) {
            $table->id('IdMedicamento');
            $table->foreignId('IdKardex')->references('IdKardex')->on('EnfKardex');
            $table->unsignedBigInteger('IdInsumo');
            $table->unsignedBigInteger('IdTipoFinanciamiento');
            $table->unsignedBigInteger('IdViaAdministracion');
            $table->float('Precio')->default(0);
            $table->string('DosisUnitaria')->nullable();
            $table->string('UnidadMedida')->nullable();
            $table->unsignedBigInteger('IdFrecuencia');
            $table->string('FrecuenciaPersonalizada')->nullable();
            $table->string('DuracionTratamiento')->nullable();
            $table->dateTime('FechaRegistro')->useCurrent();
            $table->unsignedBigInteger('IdEmpleado');
            $table->text('Observaciones')->nullable();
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
        Schema::dropIfExists('EnfKardexMedicamentos');
    }
}
