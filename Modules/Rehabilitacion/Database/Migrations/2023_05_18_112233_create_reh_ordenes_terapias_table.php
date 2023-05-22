<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRehOrdenesTerapiasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reh_ordenes_terapias', function (Blueprint $table) {
            $table->id('IdOrdenTerapia');
            $table->foreignId('IdAtencion');
            $table->foreignId('IdServicio')->nullable();
            $table->foreignId('IdMedico');
            $table->datetime('Fecha');
            $table->integer('Estado');
            $table->foreignId('IdTerapia')->constrained('reh_terapias', 'IdTerapia');
            $table->integer('Cantidad');
            $table->text('Frecuencia');
            $table->text('Indicaciones')->nullable();

            $table->integer('Evolucion')->nullable();
            $table->text('Observacion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reh_ordenes_terapias');
    }
}
