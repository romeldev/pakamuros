<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAuditoriasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Auditorias', function (Blueprint $table) {
            $table->bigIncrements('IdAuditoria');
            $table->integer('IdEmpleado');
            $table->string('Tabla');
            $table->string('Accion');
            $table->integer('IdReferencial');
            $table->dateTime('FechaCreacion',0)->useCurrent();   
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Auditorias');
    }
}
