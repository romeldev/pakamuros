<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCajaComprobanteDetallesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('CajaComprobanteDetalles', function (Blueprint $table) {
            $table->id('IdComprobanteDetalle');
            $table->unsignedBigInteger('IdComprobantePago');
            $table->char('Tipo', 1);
            $table->unsignedBigInteger('IdProducto');
            $table->unsignedInteger('Cantidad');
            $table->decimal('PrecioUnitario', 10, 2);
            $table->decimal('SubTotal', 10, 2);
            $table->decimal('Descuento', 10, 2);
            $table->decimal('Total', 10, 2);
            $table->unsignedInteger('IdUsuarioCreacion');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('CajaComprobanteDetalles');
    }
}
