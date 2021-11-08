<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAlmInventarioCabeceraTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alm_inventario_cabecera', function (Blueprint $table) {
            $table->unsignedBigInteger('inventario_id');
            $table->string('TIPO_BIEN');
            $table->string('GRUPO_BIEN');
            $table->string('CLASE_BIEN');
            $table->string('FAMILIA_BIEN');
            $table->string('ITEM_BIEN');
            $table->integer('cantidad');
            $table->float('precio');
            $table->float('total');
            $table->integer('cantidad_saldo')->default(0);
            $table->integer('cantidad_faltante')->default(0);
            $table->integer('cantidad_sobrante')->default(0);
            $table->timestamps();

            $table->foreign('inventario_id')->references('id')->on('alm_inventarios');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('alm_inventario_cabecera');
    }
}
