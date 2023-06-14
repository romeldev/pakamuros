<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRehSesionesTerapiasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reh_sesiones_terapias', function (Blueprint $table) {
            $table->id('IdSesion');
            $table->foreignId('IdOrdenTerapia')->constrained('reh_ordenes_terapias', 'IdOrdenTerapia');
            $table->foreignId('IdEmpleado')->nullable();
            $table->datetime('Fecha')->nullable();
            $table->integer('Estado')->nullable();
            $table->text('Comentario')->nullable();
            $table->json('SignosVitales')->nullable();
            $table->foreignId('IdEmpleadoSV')->nullable();
            $table->text('MotivoAusencia')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reh_sesiones_terapias');
    }
}
