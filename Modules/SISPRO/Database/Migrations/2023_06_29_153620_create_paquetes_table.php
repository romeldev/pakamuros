<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePaquetesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('paquetes', function (Blueprint $table) {
            $table->id('IdPaquete');
            $table->foreignId('IdEstado')->constrained('m_estados_paquetes', 'IdEstado');
            $table->string('Anio')->nullable();
            $table->string('Mes')->nullable();
            $table->foreignId('IdPeriodo')->nullable()->constrained('periodos', 'IdPeriodo');

            // Operacion: registrarFuaPublico
            $table->foreignId('IdEstadoEnvio')->nullable()->constrained('m_estados_envios', 'IdEstado');
            $table->string('Nombre')->nullable();
            $table->string('Respuesta')->nullable(); // En caso de rechazo
            $table->string('PaqueteId')->nullable();

            // Operacion: consultaFua
            $table->foreignId('PasoId')->nullable()->nullable()->constrained('pasos_semaforo', 'IdPaso');
            $table->string('PasoDescripcion')->nullable();
            $table->string('PasoEstado')->nullable();
            $table->string('AteCargadas')->nullable();
            $table->string('AteDuplicadas')->nullable();
            $table->string('AteConsolidadas')->nullable();
            $table->string('AteObservadas')->nullable();
            $table->string('AteProduccion')->nullable();
            $table->json('Observaciones')->nullable();

            $table->foreignId('IdDigitador')->nullable();
            $table->datetime('FechaRegistro')->nullable();

            $table->datetime('FechaEnvio')->nullable();
            $table->datetime('FechaConsulta')->nullable();

            $table->json('RespuestaEnvio')->nullable();
            $table->json('RespuestaConsulta')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('paquetes');
    }
}
