<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSolicitudsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_solicitudes', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('postulante_id');
            $table->integer('edad_postulante_anos');
            $table->date('fechaSolicitud')->useCurrent();
            $table->time('horaSolicitud')->useCurrent();
            $table->string('codigoPostulante', 6);
            $table->bigInteger('estadoexamenfisico_id')->default(1);
            $table->string('obser_examenFisico', 250)->nullable();
            $table->bigInteger('precalificacion_id')->default(1);
            $table->string('motivoRetorno', 150)->nullable();
            $table->integer('tiempoRetorno')->nullable();
            $table->date('fechaRetorno')->nullable();
            $table->string('motivoDefinitivo', 150)->nullable();
            $table->datetime('fechaPrecalifica')->nullable();
            $table->date('fechaUltimaMenstruación')->nullable();
            $table->date('fechaUltimoParto')->nullable();
            $table->integer('numGestaciones')->default(0);
            $table->bigInteger('tipodonante_id');
            $table->bigInteger('calificadonante_id')->nullable();
            $table->bigInteger('especialista_entrev_id')->nullable();
            $table->bigInteger('especialista_validador_id')->nullable();
            $table->integer('id_pacienteGalenhos')->nullable();

            $table->timestamps();

            $table->foreign('postulante_id')->references('id')->on('bs_postulantes');
            $table->foreign('estadoexamenfisico_id')->references('id')->on('bs_estados_examen_fisico');
            $table->foreign('precalificacion_id')->references('id')->on('bs_precalificaciones');
            $table->foreign('tipodonante_id')->references('id')->on('bs_tipos_donante');
            $table->foreign('calificadonante_id')->references('id')->on('bs_califica_donantes');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bs_solicitudes');
    }
}
