<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFuaAtencionAdicionalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('fua_atencion_adicionales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('IdFuaAtencion')->constrained('fua_atenciones', 'IdFuaAtencion');

            $table->string('Peso')->nullable();
            $table->string('Talla')->nullable();
            $table->string('Presion')->nullable();
            // de la gestante
            $table->string('GesCpn')->nullable();
            $table->string('GesEdadGestacional')->nullable();
            $table->string('GesAlturaUterina')->nullable();
            $table->string('GesPartoVertical')->nullable();
            $table->string('GesNroCtrlPuerperio')->nullable();
            // Del recien nacido
            $table->string('RnEdadGestacional')->nullable();
            $table->string('RnApgar1')->nullable();
            $table->string('RnApgar5')->nullable();
            $table->string('RnCorteTardioCordon')->nullable();
            // Todos
            $table->string('TodosNroCred')->nullable();
            $table->string('TodosRnPrematuro')->nullable();
            $table->string('TodosBajoPesoNacer')->nullable();
            $table->string('TodosEnfCongenita')->nullable();
            $table->string('TodosNroFamiliaresGest')->nullable();
            $table->string('TodosPab')->nullable();
            $table->string('TodosTabEedpTepsi')->nullable();
            $table->string('TodosConsejeriaNutricional')->nullable();
            $table->string('TodosConsejeriaIntegral')->nullable();
            $table->string('TodosImc')->nullable();

            // Joven y adulto
            $table->string('JoadEvaluacionIntegral')->nullable();
            // Adulto mayor
            $table->string('AdmaVacam')->nullable();
            $table->string('AdmaTamizajeSaludMental')->nullable();

            // Vacunas
            $table->string('VacunaBcg')->nullable();
            $table->string('VacunaDtp')->nullable();
            $table->string('VacunaApo')->nullable();
            $table->string('VacunaAsa')->nullable();
            $table->string('VacunaSpr')->nullable();
            $table->string('VacunaSr')->nullable();
            $table->string('VacunaHvb')->nullable();
            $table->string('VacunaInfluenza')->nullable();
            $table->string('VacunaParotid')->nullable();
            $table->string('VacunaRubeola')->nullable();
            $table->string('VacunaRotavirus')->nullable();
            $table->string('VacunaDtAdulto')->nullable();
            $table->string('VacunaIpv')->nullable();
            $table->string('VacunaPentaval')->nullable();
            $table->string('VacunaAntiamarilica')->nullable();
            $table->string('VacunaAntineumoc')->nullable();
            $table->string('VacunaAntitetanica')->nullable();
            $table->string('VacunaCompletasEdad')->nullable();
            $table->string('VacunaVph')->nullable();
            $table->string('VacunaOtraVacuna')->nullable();
            $table->string('VacunaGruposRiesgoHvb')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('fua_atencion_adicionales');
    }
}
