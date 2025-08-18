<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAPatologicoDiagnosticosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('A_patologico_diagnosticos', function (Blueprint $table) {
            $table->id('IdPatologicoDiagnostico');
            $table->foreignId('IdDetallePatologico')->nullable();
            $table->foreignId('IdDiagnostico')->nullable();
            $table->datetime('FechaAntecedente')->nullable();
            $table->string('MedicacionActual')->nullable();
            
          
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('A_patologico_diagnosticos');
    }
}
