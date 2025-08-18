<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAGinecologicoDiagnosticosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('A_ginecologico_diagnosticos', function (Blueprint $table) {
           $table->id('IdGinecologicoDiagnostico');
            $table->foreignId('IdDetalleGinecologico')->nullable();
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
        Schema::dropIfExists('A_ginecologico_diagnosticos');
    }
}
