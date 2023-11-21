<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateGestanteControlesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('gestante_controles', function (Blueprint $table) {
            $table->id('IdControl');
            $table->integer('Numero');
            $table->foreignId('IdPeriodo')->constrained('gestante_periodos', 'IdPeriodo')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('IdAtencion')->nullable();
            $table->datetime('FechaHoraControl');
            $table->integer('EgSem')->nullable();
            $table->integer('EgDia')->nullable();
            $table->string('PesoMadre')->nullable();
            $table->string('Temperatura')->nullable();
            $table->string('PresionArterial')->nullable();
            $table->string('PulsoMaterno')->nullable();
            $table->string('AlturaUterina')->nullable();
            $table->string('Situacion')->nullable();
            $table->string('Prestacion')->nullable();
            $table->string('Posicion')->nullable();
            $table->string('Fcf')->nullable();
            $table->string('MovFetal')->nullable();
            $table->string('ProteinuriaCualitativa')->nullable();
            $table->string('Edema')->nullable();
            $table->string('RefrejoOsteotendinoso')->nullable();
            $table->string('ExamenPezon')->nullable();
            $table->string('IndicFierroAcFolico')->nullable();
            $table->string('ConsumoFe')->nullable();
            $table->string('IndicCalcio')->nullable();
            $table->string('IndicAcFolico')->nullable();
            $table->string('OrientConsej')->nullable();
            $table->string('Psicoprofilaxis')->nullable();
            $table->string('EgEcoControl')->nullable();
            $table->string('PerfilBiofisico')->nullable();
            $table->datetime('FechaCita')->nullable();
            $table->string('VisitaDomiciliaria')->nullable();
            $table->string('PlanParto')->nullable();
            $table->string('Acompaniante')->nullable();
            $table->text('Observaciones')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('gestante_controles');
    }
}
