<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAlmSolicitudesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alm_solicitudes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('solicitud_id')->nullable();
            $table->unsignedBigInteger('nro_solicitud_por_centro_costo');
            $table->unsignedBigInteger('empleado_solicita_id');
            $table->unsignedBigInteger('empleado_responde_id')->nullable();
            $table->unsignedBigInteger('centro_costo_solicita_id');
            $table->unsignedBigInteger('centro_costo_solicitado_id');
            $table->unsignedBigInteger('estado_solicitud_id');
            $table->unsignedBigInteger('tipo_solicitud_id');
            $table->string('nro_referencia')->nullable();
            $table->text('descripcion_solicitud')->nullable();
            $table->text('descripcion_respuesta')->nullable();
            $table->dateTime('fecha_respuesta')->nullable();
            $table->timestamps();

            $table->foreign('centro_costo_solicita_id')->references('id')->on('alm_centros_costo');
            $table->foreign('centro_costo_solicitado_id')->references('id')->on('alm_centros_costo');
            $table->foreign('estado_solicitud_id')->references('id')->on('alm_estados_solicitud');
            $table->foreign('tipo_solicitud_id')->references('id')->on('alm_tipos_solicitud');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('alm_solicitudes');
    }
}
