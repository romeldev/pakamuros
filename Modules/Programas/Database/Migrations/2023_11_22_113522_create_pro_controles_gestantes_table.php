<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProControlesGestantesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pro_controles_gestantes', function (Blueprint $table) {
            $table->foreignId('IdControl')->constrained('pro_controles', 'IdControl');
            $table->integer('NroControl')->nullable();
            $table->json('ControlPrenatal')->nullable();
            $table->json('Filiacion')->nullable();
            $table->json('GestacionAnterior')->nullable();
            $table->json('AntecedentesFamiliares')->nullable();
            $table->json('AntecedentesPersonales')->nullable();
            $table->json('AntecedentesObstetricos')->nullable();
            $table->json('VacunasPrevias')->nullable();
            $table->json('PesoTalla')->nullable();
            $table->json('Antitetanica')->nullable();
            $table->json('TipoSangre')->nullable();
            $table->json('FumaDrogas')->nullable();
            $table->json('Fum')->nullable();
            $table->json('Hosp')->nullable();
            $table->json('Emer')->nullable();
            $table->json('VioGen')->nullable();
            $table->json('ExamenFisico')->nullable();
            $table->json('ExamenesLab')->nullable();
            $table->integer('Progreso')->nullable();

            $table->primary('IdControl');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pro_controles_gestantes');
    }
}
