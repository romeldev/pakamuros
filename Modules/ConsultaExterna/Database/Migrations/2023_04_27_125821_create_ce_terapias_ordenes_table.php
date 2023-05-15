<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCeTerapiasOrdenesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ce_terapias_ordenes', function (Blueprint $table) {
            $table->id('IdOrden');
            $table->foreignId('IdAtencion');
            $table->foreignId('IdServicio')->nullable();
            $table->foreignId('IdMedico');
            $table->datetime('Fecha');
            $table->integer('Estado');

            $table->foreignId('IdTipoTerapia')->constrained('ce_tipos_terapias', 'IdTipoTerapia');
            $table->foreignId('IdTerapia')->constrained('ce_terapias', 'IdTerapia');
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
        Schema::dropIfExists('ce_terapias_ordenes');
    }
}
