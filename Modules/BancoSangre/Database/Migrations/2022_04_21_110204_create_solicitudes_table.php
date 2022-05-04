<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSolicitudesTable extends Migration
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
            $table->bigInteger('id_postulante');
            $table->datetime('fechaSolicitud')->useCurrent();
            $table->string('codigoPostulante', 6);
            $table->bigInteger('id_estadoExamenFisico')->default(1);
            $table->string('obser_examenFisico', 250)->nullable();
            $table->bigInteger('id_precalifica')->nullable();
            $table->string('motivoRetorno', 150)->nullable();
            $table->integer('tiempoRetorno')->nullable();
            $table->date('fechaRetorno')->nullable();
            $table->string('motivoDefinitivo', 150)->nullable();
            $table->datetime('fechaPrecalifica')->nullable();
            $table->date('fechaUltimaMenstruación')->nullable();
            $table->date('fechaUltimoParto')->nullable();
            $table->integer('numGestaciones')->default(0);
            $table->bigInteger('id_tipoDonante');
            $table->bigInteger('id_calificaDonante')->nullable();
            $table->integer('id_pacienteGalenhos')->nullable();

            $table->timestamps();

            $table->foreign('id_postulante')->references('id')->on('bs_postulante');
            $table->foreign('id_estadoExamenFisico')->references('id')->on('bs_estadoExamenFisico');
            $table->foreign('id_precalifica')->references('id')->on('bs_precalifica');
            $table->foreign('id_tipoDonante')->references('id')->on('bs_tiposDonante');
            $table->foreign('id_calificaDonante')->references('id')->on('bs_calificaDonante');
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
