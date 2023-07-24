<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxSolicitudSalaOperacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_solicitud_sala_operaciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('usuario_id');
            $table->unsignedBigInteger('especialista_id');
            $table->unsignedBigInteger('asistente_id')->nullable();
            $table->unsignedBigInteger('paciente_id');
            $table->unsignedBigInteger('servicio_id');
            $table->unsignedBigInteger('atencion_id');
            $table->unsignedBigInteger('solicitud_hosp_id')->nullable();
            $table->unsignedBigInteger('tipo_edad_id');
            $table->unsignedBigInteger('IdSiaSis');
            $table->unsignedInteger('edad');
            $table->boolean('es_emergencia')->default(0)->nullable(); // 0: Urgencia, 1: Programada
            $table->unsignedBigInteger('tiempo_operatorio');
            $table->date('fecha_estimada_qx')->nullable();
            $table->string("hemoglobina")->nullable();
            $table->string("grupo_sanguineo")->nullable();
            $table->string("factor_rh")->nullable();
            $table->text('consecuencias_no_trat')->nullable();
            $table->text('observacion')->nullable();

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
        Schema::dropIfExists('cqx_solicitud_sala_operaciones');
    }
}
