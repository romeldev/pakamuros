<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInterconsultaDiagnosticosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('interconsulta_diagnosticos', function (Blueprint $table) {
            $table->foreignId('IdInterconsulta')->constrained('interconsultas', 'IdInterconsulta');
            $table->foreignId('IdDiagnostico');
            $table->foreignId('IdSubclasificacionDx');
            $table->integer('Tipo')->nullable();
            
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
        Schema::dropIfExists('interconsulta_diagnosticos');
    }
}
