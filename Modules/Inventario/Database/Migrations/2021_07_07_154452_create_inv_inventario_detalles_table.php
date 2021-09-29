<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvInventarioDetallesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inv_inventario_detalles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inventario_id');
            $table->string('TIPO_BIEN');
            $table->string('GRUPO_BIEN');
            $table->string('CLASE_BIEN');
            $table->string('FAMILIA_BIEN');
            $table->string('ITEM_BIEN');
            $table->string('lote');
            $table->dateTime('fecha_vencimiento',0)->nullable();
            $table->integer('cantidad');
            $table->float('precio');
            $table->string('registro_sanitario');
            $table->integer('cantidad_saldo')->default(0);
            $table->integer('cantidad_faltante')->default(0);
            $table->integer('cantidad_sobrante')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inv_inventario_detalles');
    }
}
