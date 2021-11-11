<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAlmMovimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alm_movimientos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inventario_origen_id');
            $table->unsignedBigInteger('inventario_destino_id');
            $table->enum('tipo_movimiento',['E','S'])->default('S');
            $table->unsignedBigInteger('tipo_concepto_id');
            $table->unsignedBigInteger('tipo_documento_id');
            $table->unsignedBigInteger('estado_movimiento_id')->default(1);
            $table->unsignedBigInteger('empleado_id');
            $table->unsignedBigInteger('solicitud_id')->nullable();
            $table->string('TIPO_BIEN');
            $table->string('GRUPO_BIEN');
            $table->string('CLASE_BIEN');
            $table->string('FAMILIA_BIEN');
            $table->string('ITEM_BIEN');
            $table->string('lote');
            $table->dateTime('fecha_vencimiento',0)->nullable();
            $table->integer('cantidad');
            $table->float('precio');
            $table->string('codigo_documento')->nullable();
            $table->timestamps();

            $table->foreign('inventario_origen_id')->references('id')->on('alm_inventarios');
            $table->foreign('inventario_destino_id')->references('id')->on('alm_inventarios');
            $table->foreign('tipo_concepto_id')->references('id')->on('alm_tipos_concepto');
            $table->foreign('tipo_documento_id')->references('id')->on('alm_tipos_documento');
            $table->foreign('estado_movimiento_id')->references('id')->on('alm_estados_movimiento');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('alm_movimientos');
    }
}
