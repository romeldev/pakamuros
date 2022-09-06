<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateHospSolicitudesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hosp_solicitudes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('especialista_id');
            $table->unsignedBigInteger('paciente_id');
            $table->unsignedBigInteger('servicio_id');
            $table->unsignedBigInteger('atencion_id');
            $table->unsignedBigInteger('tipo_edad_id');
            $table->integer('edad');
            $table->date('fecha_hospitalizacion');
            $table->time('hora_hospitalizacion');
            $table->date('fecha_estimada_qx')->nullable();
            $table->string('apoderado',100)->nullable();
            $table->string('telefono_apoderado',20)->nullable();
            $table->string('cama',20)->nullable();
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
        Schema::dropIfExists('hosp_solicitudes');
    }
}
