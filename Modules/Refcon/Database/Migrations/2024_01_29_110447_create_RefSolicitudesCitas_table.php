<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefSolicitudesCitasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefSolicitudesCitas', function (Blueprint $table) {
            $table->id('IdSolicitudCita');
            $table->foreignId('IdSolicitud')->constrained('RefSolicitudes', 'IdSolicitud')->onDelete('cascade');
            $table->text('ResumenAnamnesis');
            $table->text('ResumenExamenFisico');
            $table->string('Temperatura');
            $table->string('Peso')->nullable();
            $table->string('Talla')->nullable();
            $table->string('Presion')->nullable();
            $table->string('FrecuenciaCardiaca');
            $table->string('FrecuenciaRespiratoria');

            $table->foreignId('IdSiaSis')->nullable();
            $table->foreignId('IdFinanciador')->constrained('RefFinanciadores', 'IdFinanciador');
            $table->foreignId('IdTipoSeguro')->nullable()->constrained('RefTiposSeguro', 'IdTipoSeguro');
            $table->string('NroSeguro')->nullable();
            $table->datetime('FechaVencimiento')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RefSolicitudesCitas');
    }
}
