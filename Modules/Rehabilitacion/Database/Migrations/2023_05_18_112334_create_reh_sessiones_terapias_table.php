<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRehSessionesTerapiasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reh_sessiones_terapias', function (Blueprint $table) {
            $table->id('IdSesion');
            $table->foreignId('IdOrdenTerapia')->constrained('reh_ordenes_terapias', 'IdOrdenTerapia');
            $table->foreignId('IdEmpleado')->nullable();
            $table->datetime('Fecha')->nullable();
            $table->integer('Estado')->nullable();
            $table->text('Comentario')->nullable();
            $table->json('SignosVitales')->nullable();
            $table->foreignId('IdEmpleadoSV')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reh_sessiones_terapias');
    }
}
