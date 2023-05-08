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
            $table->foreignId('IdEmpleado');
            $table->datetime('Fecha');
            $table->integer('Estado');
            $table->text('Comentario')->nullable();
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
