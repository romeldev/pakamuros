<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEvolucionDietasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('evolucion_dietas', function (Blueprint $table) {
            $table->id('IdEvolucionDieta');
            $table->datetime('Fecha')->nullable();
            $table->foreignId('IdEvolucion')->constrained('evoluciones', 'IdEvolucion');
            $table->foreignId('IdDietaTipoRacion')->constrained('dieta_tipo_raciones', 'IdDietaTipoRacion');
            $table->foreignId('IdDietaConsistencia')->constrained('dieta_consistencias', 'IdDietaConsistencia');
            $table->foreignId('IdDietaTipo1')->nullable()->constrained('dieta_tipos1', 'IdDietaTipo1');
            $table->foreignId('IdDietaTipo2')->nullable()->constrained('dieta_tipos2', 'IdDietaTipo2');
            $table->string('VolToma')->nullable();
            $table->string('ProtToma')->nullable();
            $table->text('ObservacionDieta')->nullable();
            $table->text('ObservacionMenu')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('evolucion_dietas');
    }
}
