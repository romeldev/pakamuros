<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEvolucionDiagnosticosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('evolucion_diagnosticos', function (Blueprint $table) {
            $table->id('IdEvolucionDiagnostico');
            $table->foreignId('IdEvolucion')->constrained('evoluciones', 'IdEvolucion');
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
        Schema::dropIfExists('evolucion_diagnosticos');
    }
}
