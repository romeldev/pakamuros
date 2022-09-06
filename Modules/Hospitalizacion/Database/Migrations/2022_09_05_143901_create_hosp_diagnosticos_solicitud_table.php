<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateHospDiagnosticosSolicitudTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hosp_diagnosticos_solicitud', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('diagnostico_id')->unsigned();
            $table->foreignId('solicitud_id')->constrained('hosp_solicitudes');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('hosp_diagnosticos_solicitud');
    }
}
