<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEmInterconsultaDiagnosticosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('em_interconsulta_diagnosticos', function (Blueprint $table) {
            $table->foreignId('IdInterconsulta')->constrained('em_interconsultas', 'IdInterconsulta');
            $table->foreignId('IdDiagnostico');
            $table->foreignId('IdSubclasificacion');
            $table->foreignId('IdOrden')->nullable();
            $table->primary(['IdInterconsulta', 'IdDiagnostico']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('em_interconsulta_diagnosticos');
    }
}
