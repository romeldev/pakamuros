<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFuasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('fuas', function (Blueprint $table) {
            $table->id('IdFua');
            $table->foreignId('IdAtencion')->nullable();
            $table->foreignId('IdEstado')->constrained('m_estados_fua', 'IdEstado');
            $table->string('Anio');
            $table->string('Mes');

            $table->string('FuaDisa');
            $table->string('Lote');
            $table->string('Correlativo');

            $table->string('IpressRenaes');

            // Colegio
            $table->string('CodigoIE')->nullable();
            $table->string('IdNivelIE')->nullable();
            $table->string('IdGradoIE')->nullable();
            $table->string('SeccionIE')->nullable();
            $table->string('IdTurnoIE')->nullable();

            // Personal que atiende
            $table->integer('PersonalAtiende');
            $table->foreignId('CodigoOfertaFlexible')->nullable();
            $table->foreignId('IdLugarAtencion');
            $table->integer('IdTipoAtencion');
            $table->string('OrigenRefRenaes')->nullable();
            $table->string('OrigenRefNumero')->nullable();

            // Datos del asegurado/Usuario
            $table->foreignId('IdTipoDocumento');
            $table->string('NumeroDocumento');
            $table->string('NumeroHistoria');
            $table->string('ApellidoPaterno');
            $table->string('ApellidoMaterno');
            $table->string('PrimerNombre');
            $table->string('OtrosNombres')->nullable();
            $table->foreignId('IdSexo');
            $table->string('IdEtnia')->nullable();
            $table->foreignId('IdEdad')->nullable();
            $table->integer('Edad')->nullable();
            $table->foreignId('IdCondicionMaterna')->nullable();
            $table->datetime('FechaParto')->nullable();
            $table->datetime('FechaNacimiento');
            $table->datetime('FechaFallecimiento')->nullable();
            $table->string('AfiliacionDisa');
            $table->string('AfiliacionTipoFormato');
            $table->string('AfiliacionNroFormato');
            $table->foreignId('IdSiasis');


            // Datos de la atencion
            $table->datetime('FechaAtencion');
            $table->string('CodigoUps')->nullable();
            $table->string('CodigoAutorizacion')->nullable();
            $table->string('NroFuaVincular')->nullable();

            // Concepto Prestacional
            $table->foreignId('IdModalidadAtencion');
            $table->string('CpAutorizacion')->nullable();
            $table->string('CpMonto')->nullable();
            $table->string('CodigoPrestacion')->nullable();

            // Hospitalizacion
            $table->datetime('FechaIngresoHos')->nullable();
            $table->datetime('FechaAltaHos')->nullable();
            $table->datetime('FechaCorteAdmin')->nullable();

            // Salida
            $table->string('IdDestinoAsegurado')->nullable();
            $table->string('DestinoRefRenaes')->nullable();
            $table->string('DestinoRefNumero')->nullable();

            $table->text('Observaciones')->nullable();
            $table->datetime('FechaRegistro');
            $table->foreignId('IdDigitador');

            $table->json('EstadoObservaciones')->nullable();
            $table->boolean('Manual')->nullable()->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('fuas');
    }
}
