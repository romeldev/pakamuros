<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAlmSaldosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alm_saldos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inventario_id');
            $table->string('TIPO_BIEN');
            $table->string('GRUPO_BIEN');
            $table->string('CLASE_BIEN');
            $table->string('FAMILIA_BIEN');
            $table->string('ITEM_BIEN');
            $table->integer('cantidad');
            $table->float('precio');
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
        Schema::dropIfExists('alm_saldos');
    }
}
