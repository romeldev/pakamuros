<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxReportesAnestesiologoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_reportes_anestesiologo', function (Blueprint $table) {
            $table->id('IdReporteAnestesiologo');
            $table->foreignId('IdProgramacion')->constrained("cqx_programaciones", 'IdProgramacion')->nullable();
            $table->datetime('InicioAnestesia')->nullable();
            $table->datetime('FinAnestesia')->nullable();
            $table->datetime('InicioCirugia')->nullable();
            $table->datetime('FinCirugia')->nullable();
            $table->boolean('UltimoAnestEnSala')->nullable();
            $table->foreignId('IdUltimoAnestesiologo')->nullable();
            $table->foreignId('IdTipoAnestesiaAplicada')->nullable()->constrained("cqx_tipos_anestesia", 'IdTipoAnestesia');
            $table->string('OtraAnestesiaAplicada')->nullable();
            $table->text('Induccion')->nullable();
            $table->text('Mantenimiento')->nullable();
            $table->text('RecuperacionPostAnestesica')->nullable();
            $table->text('CondicionAbandonarSop')->nullable();
            $table->text('Indicaciones')->nullable();
            $table->foreignId("IdDestinoPaciente")->nullable()->constrained("cqx_destinos_paciente", 'IdDestinoPaciente');
            $table->foreignId('IdServicioDestino')->nullable();
            $table->string('OtroDestinoPaciente')->nullable();
            $table->text('Grafica')->nullable();
            $table->string('Balance')->nullable();
            $table->string('TratamientoSOP')->nullable();
            $table->string('ComplicacionesSOP')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_reportes_anestesiologo');
    }
}
