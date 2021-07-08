<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvProductosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inv_productos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('SEC_EJEC');
            $table->string('TIPO_BIEN', 1);
            $table->string('GRUPO_BIEN', 2);
            $table->string('CLASE_BIEN', 2);
            $table->string('FAMILIA_BIEN', 4);
            $table->string('ITEM_BIEN', 4);
            $table->string('nombre');
            $table->unsignedBigInteger('id_marca');
            $table->unsignedBigInteger('id_unidad_medida');
            $table->dateTime('fecha_reg',0)->useCurrent();
            $table->dateTime('fecha_act',0)->useCurrent();
            $table->foreign('id_marca')->references('id')->on('inv_marcas');
            $table->foreign('id_unidad_medida')->references('id')->on('inv_unidades_medida');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inv_productos');
    }
}
