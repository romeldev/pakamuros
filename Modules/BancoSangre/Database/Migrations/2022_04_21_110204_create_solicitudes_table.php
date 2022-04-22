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
            $table->bigInteger('idbs_postulante');
            $table->datetime('fechaSolicitud');
            $table->string('codigoPostulante',6);
            $table->bigInteger('idbs_estadoExamenFisico');
            $table->string('obser_examenFisico',250);
            $table->bigInteger('idbs_precalifica');
            $table->string('motivoRetorno',150);
            $table->integer('tiempoRetorno');
            $table->date('fechaRetorno');
            $table->string('motivoDefinitivo',150);
            $table->datetime('fechaPrecalifica');
            $table->date('fechaUltimaMenstruación');
            $table->date('fechaUltimoParto');
            $table->integer('numGestaciones');
            $table->bigInteger('idbs_tiposDonante');
            $table->bigInteger('idbs_calificaDonante');
            $table->integer('id_pacienteGalenhos');
            
            $table->timestamps();

            $table->foreign('idbs_postulante')->references('id')->on('bs_postulante') ; 
            $table->foreign('idbs_estadoExamenFisico')->references('id')->on('bs_estadoExamenFisico') ; 
            $table->foreign('idbs_precalifica')->references('id')->on('bs_precalifica') ; 
            $table->foreign('idbs_tiposDonante')->references('id')->on('bs_tiposDonante') ; 
            $table->foreign('idbs_calificaDonante')->references('id')->on('bs_calificaDonante') ; 
            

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
