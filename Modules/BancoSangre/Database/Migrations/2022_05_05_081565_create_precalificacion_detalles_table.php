<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePrecalificacionDetallesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_precalificacion_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('solicitud_id')->constrained('bs_solicitudes');
            $table->integer('tiempo')->nullable();
            $table->foreignId('permanencia_id')->constrained('bs_permanencias')->nullable();
            $table->foreignId('precalificacion_id')->constrained('bs_calificaciones');
            $table->date('fecha_habilitacion')->nullable();
            $table->string('motivo')->nullable();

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
        Schema::dropIfExists('bs_precalificacion_detalles');
    }
}
