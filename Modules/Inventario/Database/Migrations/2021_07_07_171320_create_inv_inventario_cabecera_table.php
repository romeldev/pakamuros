<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvInventarioCabeceraTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inv_inventario_cabecera', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_producto');
            $table->integer('cantidad');
            $table->float('precio');
            $table->float('total');
            $table->string('registro_sanitario');
            $table->integer('cantidad_saldo')->default(0);
            $table->integer('cantidad_faltante')->default(0);
            $table->integer('cantidad_sobrante')->default(0);

            $table->foreign('id_producto')->references('id')->on('inv_productos');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inv_inventario_cabecera');
    }
}
