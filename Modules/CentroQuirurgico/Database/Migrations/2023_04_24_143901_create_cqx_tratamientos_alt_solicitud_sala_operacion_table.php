<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxTratamientosAltSolicitudSalaOperacionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_tratamientos_alt_solicitud_sala_operacion', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('producto_id')->unsigned();
            $table->string('CodigoCIE10', 10)->nullable();
            $table->char('tipo',1);
            $table->foreignId('solicitud_id')->constrained('cqx_solicitud_sala_operaciones');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_tratamientos_alt_solicitud_sala_operacion');
    }
}
