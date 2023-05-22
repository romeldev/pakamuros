<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfEvolucionesDiagnosticosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('enf_evoluciones_diagnosticos', function (Blueprint $table) {
            $table->id('IdEvolucionDiagnostico');
            $table->foreignId('IdEvolucion')->constrained('enf_evoluciones', 'IdEvolucion');
            $table->foreignId('IdDiagnostico')->constrained('enf_nanda_diagnosticos', 'IdDiagnostico');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('enf_evoluciones_diagnosticos');
    }
}
