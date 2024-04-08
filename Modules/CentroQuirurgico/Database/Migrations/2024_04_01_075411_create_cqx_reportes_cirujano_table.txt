<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxReportesAcTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_reportes_ac', function (Blueprint $table) {
            $table->id('IdReporteAc');
            $table->string('TipoReporte')->nullable();

            $table->datetime('FechaInicioAnestesia')->nullable();
            $table->datetime('FechaFinAnestesia')->nullable();
            $table->datetime('FechaInicioCirugia')->nullable();
            $table->datetime('FechaFinCirugia')->nullable();

            $table->foreignId("IdSolicitudSop")->constrained("cqx_solicitud_sala_operaciones", 'id')->nullable();
            $table->boolean("UltimoAnestEnSala")->nullable();
            $table->foreignId("IdUltimoAnestesiologo")->nullable();
            $table->foreignId("IdTipoAnestesiaAplicada")->constrained("cqx_tipos_anestesia", 'IdTipoAnestesia')->nullable();
            $table->string("OtraAnestesiaAplicada")->nullable();
            $table->text("Grafica")->nullable();
            $table->text("Balance")->nullable();
            $table->foreignId("IdTipoRecuentoGasa")->constrained("cqx_tipos_recuentos_gasas", 'IdTipoRecuentoGasa')->nullable();
            $table->string("RecuentoGasasObservacion")->nullable();
            $table->text("Induccion")->nullable();
            $table->text("Mantenimiento")->nullable();
            $table->text("RecuperacionPostAnestesica")->nullable();
            $table->text("CondicionAbandonarSop")->nullable();
            $table->text("Indicaciones")->nullable();
            $table->foreignId("IdDestinoPaciente")->constrained('cqx_destinos_paciente', 'IdDestinoPaciente')->nullable();
            $table->foreignId("IdServicioDestino")->nullable();
            $table->text("OtroDestinoPaciente")->nullable();

            // reporte medico
            $table->text("HallazgosQuirurgicos")->nullable();
            $table->text("ProcedimientoQuirurgico")->nullable();
            $table->boolean("MuestraQuirurgica")->nullable();
            $table->text("SolicitudPatologica")->nullable();
            $table->text("ObservacionesCirujano")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_reportes_ac');
    }
}
