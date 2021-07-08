<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvInventarioTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inv_inventario', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_almacen');
            $table->integer('numero_inventario');
            $table->dateTime('fecha_cierre',0)->useCurrent();
            $table->dateTime('fecha_creacion',0)->useCurrent();
            $table->dateTime('fecha_modificacion',0)->useCurrent();
            $table->unsignedBigInteger('id_estado_inventario')->default(1);
            $table->unsignedBigInteger('id_empleado');

            $table->foreign('id_almacen')->references('id')->on('inv_almacenes');
            $table->foreign('id_estado_inventario')->references('id')->on('inv_estados_inventario');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inv_inventario');
    }
}
