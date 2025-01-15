<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefEstadosReferenciaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RefReferenciasDiagnosticos');
        Schema::dropIfExists('RefReferenciasResponsables');
        Schema::dropIfExists('RefReferenciasTratamientos');
        Schema::dropIfExists('RefReferenciasProcedimientos');
        Schema::dropIfExists('RefReferenciasTransportes');
        Schema::dropIfExists('RefReferenciasPacientes');
        Schema::dropIfExists('RefReferenciasCitas');
        Schema::dropIfExists('RefReferencias');
        
        Schema::dropIfExists('RefEstadosReferencia');
    }
}
