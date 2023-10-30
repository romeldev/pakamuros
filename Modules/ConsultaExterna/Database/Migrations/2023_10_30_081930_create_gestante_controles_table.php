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
            $table->id();
            $table->foreignId('IdPeriodo')->nullable()->constrained('gestante_periodos');
            $table->datetime('FechaHoraControl');
            $table->string('EdadGestacional')->nullable();
            $table->string('PesoMadre')->nullable();
            $table->string('Temperatura')->nullable();
            $table->string('PresionArterial')->nullable();
            $table->string('PulsoMaterno')->nullable();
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
            $table->foreignId('IdEstablecimiento')->nullable();
            $table->foreignId('IdResponsable')->nullable();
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
