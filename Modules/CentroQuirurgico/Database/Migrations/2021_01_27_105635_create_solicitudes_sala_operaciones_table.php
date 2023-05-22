<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSolicitudesSalaOperacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('CQX_SolicitudesSalaOperaciones', function (Blueprint $table) {
            $table->bigIncrements('IdSolicitudSalaOperaciones');
            $table->date('Fecha');
            $table->date('FechaEstimadaQX');
            $table->bigInteger('IdOrdenOperatoria');
            $table->bigInteger('IdPaciente');
            $table->bigInteger('IdAtencion');
            $table->bigInteger('IdFuenteFinanciamiento');
            $table->bigInteger('IdDiagnostico');
            $table->bigInteger('IdProducto');
            $table->time('TiempoOperatorio');
            $table->time('TiempoAnestesia');
            $table->bigInteger('IdMedico');
            //El IdAsistente se obtiene de la tabla empleados
            $table->bigInteger('IdAsistente');
            $table->string('Hemoglobina');
            $table->string('GrupoSanguineo');
            $table->boolean('NecesitaTransfusion')->default(false);
            $table->text('Observaciones')->nullable();
            $table->bigInteger('IdUsuario');
            $table->dateTime('FechaReg',0)->useCurrent();
            $table->dateTime('FechaEdi',0)->nullable();

            $table->foreign('IdOrdenOperatoria')->references('IdOrdenOperatoria')->on('CQX_OrdenesOperatorias')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('CQX_SolicitudesSalaOperaciones');
    }
}
