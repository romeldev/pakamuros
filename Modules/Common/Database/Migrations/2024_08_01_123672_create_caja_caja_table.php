<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCajaCajaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('caja_caja', function (Blueprint $table) {

            $table->id('idcaja');

            $table->string('codigo');
            $table->string('descripcion');

            $table->string('loginPC')->nullable();
            $table->string('impresoraDefault')->nullable();
            $table->string('impresora2')->nullable();

            $table->unsignedBigInteger('IdTipoComprobante'); // Clave foránea

            $table->string('serieImpresoraDefault')->nullable();
            $table->string('serieImpresora2')->nullable();

            // Definir la clave foránea
            $table->foreign('IdTipoComprobante')->references('id')->on('caja_tipo_comprobante')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('caja_caja');
    }
}
