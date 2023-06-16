<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEmHistoriasEmergenciaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('em_historias_emergencia', function (Blueprint $table) {
            $table->id('IdHistoria');
            $table->foreignId('IdAtencion');
            $table->foreignId('IdMedico');
            $table->json('Anamnesis')->nullable();
            $table->text('Antecedentes')->nullable();
            $table->text('Rams')->nullable();
            $table->text('Transfusiones')->nullable();
            $table->json('SignosVitales')->nullable();
            $table->json('ExamenFisico')->nullable();
            $table->json('DiagnosticosIngreso')->nullable();
            $table->json('ExamenesAuxiliares')->nullable();
            $table->json('Tratamiento')->nullable();
            $table->json('Interconsultas')->nullable();
            $table->json('ProcMedQuir')->nullable();
            $table->json('DiagnosticosEgreso')->nullable();
            $table->foreignId('IdDestinoAtencion')->nullable();
            $table->datetime('FechaAlta')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('em_historias_emergencia');
    }
}
