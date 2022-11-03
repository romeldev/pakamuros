<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEmTriajeDiagnosticosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('em_triaje_diagnosticos', function (Blueprint $table) {
            $table->foreignId('IdTriaje')->constrained('em_triajes');
            $table->foreignId('IdDiagnostico');
            $table->foreignId('IdClasificacionDx');
            $table->foreignId('IdSubclasificacionDx');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('em_triaje_diagnosticos');
    }
}
