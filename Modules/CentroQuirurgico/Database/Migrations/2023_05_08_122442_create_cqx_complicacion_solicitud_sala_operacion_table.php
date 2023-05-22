<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxComplicacionSolicitudSalaOperacionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_complicacion_solicitud_sala_operacion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('solicitud_id')->constrained('cqx_solicitud_sala_operaciones');
            $table->foreignId('complicacion_id')->constrained('cqx_complicaciones');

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
        Schema::dropIfExists('cqx_complicacion_solicitud_sala_operacion');
    }
}
