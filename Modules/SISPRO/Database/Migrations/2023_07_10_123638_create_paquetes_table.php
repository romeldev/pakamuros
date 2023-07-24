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
            $table->foreignId('IdResumen')->constrained('fua_resumenes', 'IdResumen');
            $table->foreignId('IdEstado')->constrained('m_estados_paquetes', 'IdEstado');

            // Operacion: registrarFuaPublico
            $table->foreignId('IdEstadoEnvio')->constrained('m_estados_envios', 'IdEstado');
            $table->string('Nombre')->nullable();
            $table->string('Respuesta')->nullable(); // En caso de rechazo
            $table->string('PaqueteId')->nullable();

            // Operacion: consultaFua
            $table->foreignId('PasoId')->nullable()->constrained('pasos_semaforo', 'IdPaso');
            $table->string('PasoDescripcion')->nullable();
            $table->string('PasoEstado')->nullable();
            $table->string('AteCargadas')->nullable();
            $table->string('AteDuplicadas')->nullable();
            $table->string('AteConsolidadas')->nullable();
            $table->string('AteObservadas')->nullable();
            $table->string('AteProduccion')->nullable();
            $table->json('Observaciones')->nullable();

            $table->datetime('FechaEnvio')->nullable();
            $table->datetime('FechaConsulta')->nullable();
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
