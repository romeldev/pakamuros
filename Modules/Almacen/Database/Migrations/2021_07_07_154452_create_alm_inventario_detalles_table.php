<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAlmInventarioDetallesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alm_inventario_detalles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inventario_id');
            $table->unsignedBigInteger('ingreso_inv_id');
            $table->string('TIPO_BIEN');
            $table->string('GRUPO_BIEN');
            $table->string('CLASE_BIEN');
            $table->string('FAMILIA_BIEN');
            $table->string('ITEM_BIEN');
            $table->string('lote')->nullable();
            $table->boolean('estado')->default(true);
            $table->dateTime('fecha_vencimiento',0)->nullable();
            $table->float('cantidad');
            $table->float('precio');
            $table->float('cantidad_saldo')->default(0);
            $table->float('cantidad_faltante')->default(0);
            $table->float('cantidad_sobrante')->default(0);
            $table->timestamps();
            $table->foreign('inventario_id')->references('id')->on('alm_inventarios');
            $table->foreign('ingreso_inv_id')->references('id')->on('alm_ingresos_inv');
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('alm_inventario_detalles');
    }
}
