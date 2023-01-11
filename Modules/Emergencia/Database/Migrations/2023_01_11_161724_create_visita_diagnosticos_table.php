<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVisitaDiagnosticosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('visita_diagnosticos', function (Blueprint $table) {
            $table->id('IdVisitaDiagnostico');
            $table->foreignId('IdVisitaMedica')->constrained('visitas_medicas', 'IdVisitaMedica');
            $table->foreignId('IdClasificacionDx');
            $table->foreignId('IdDiagnostico');
            $table->foreignId('IdSubClasificacionDx');
            $table->foreignId('IdOrdenDx')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('visita_diagnosticos');
    }
}
