<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCajaComprobanteAdicionalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('caja_comprobante_adicionales', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('IdComprobantePago');
            $table->string('fact_doc_id', 2)->nullable();
            $table->string('idsis')->nullable();
            $table->string('IdPreventa')->nullable();
            $table->string('IdOrdenPago')->nullable();
            $table->string('fact_doc_id_receptor', 2)->nullable();
            $table->string('nro_doc_receptor', 11)->nullable();
            $table->string('razon_social_receptor')->nullable();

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
        Schema::dropIfExists('caja_comprobante_adicionales');
    }
}
