<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCeTerapiasSesionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ce_terapias_sesiones', function (Blueprint $table) {
            $table->id('IdSesion');
            $table->foreignId('IdOrden')->constrained('ce_terapias_ordenes', 'IdOrden');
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
        Schema::dropIfExists('ce_terapias_sesiones');
    }
}
